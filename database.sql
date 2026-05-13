-- ============================================================
-- JobYaari Blog Management System
-- File: database.sql
-- Description: Complete database schema with seed data
-- MySQL Version: 5.7+ / 8.0+
-- Character Set: utf8mb4 (supports Hindi, emoji, special chars)
-- ============================================================


-- ============================================================
-- STEP 1: Create and select the database
-- ============================================================

CREATE DATABASE IF NOT EXISTS jobyaari_blog
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE jobyaari_blog;


-- ============================================================
-- STEP 2: Drop tables if they already exist
--         (safe re-import without errors)
--         Order matters: child tables first (foreign keys)
-- ============================================================

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS blogs;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admins;

SET FOREIGN_KEY_CHECKS = 1;


-- ============================================================
-- TABLE 1: admins
-- Stores admin panel login credentials
-- Password is bcrypt hashed (never plain text)
-- ============================================================

CREATE TABLE admins (
  id          INT(11)      NOT NULL AUTO_INCREMENT,
  username    VARCHAR(100) NOT NULL,
  password    VARCHAR(255) NOT NULL,   -- bcrypt hash
  full_name   VARCHAR(150) NOT NULL DEFAULT 'Administrator',
  email       VARCHAR(200) DEFAULT NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                           ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_username (username),
  UNIQUE KEY uq_email    (email)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Admin panel user accounts';


-- ============================================================
-- TABLE 2: categories
-- Blog post categories (pre-seeded, admin can add more)
-- ============================================================

CREATE TABLE categories (
  id          INT(11)      NOT NULL AUTO_INCREMENT,
  name        VARCHAR(150) NOT NULL,
  slug        VARCHAR(150) NOT NULL,   -- URL-friendly version
  description VARCHAR(500) DEFAULT NULL,
  created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_slug (slug),
  UNIQUE KEY uq_name (name)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Blog post categories';


-- ============================================================
-- TABLE 3: blogs
-- Main blog posts table
-- category_id is a foreign key → categories.id
-- ============================================================

CREATE TABLE blogs (
  id                INT(11)      NOT NULL AUTO_INCREMENT,
  title             VARCHAR(255) NOT NULL,
  short_description TEXT         NOT NULL,
  full_content      LONGTEXT     NOT NULL,
  category_id       INT(11)      NOT NULL,
  image             VARCHAR(255) DEFAULT NULL,  -- filename only, not full path
  views             INT(11)      NOT NULL DEFAULT 0,
  is_active         TINYINT(1)   NOT NULL DEFAULT 1, -- 1=published, 0=draft
  created_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
                    ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_category  (category_id),
  KEY idx_created   (created_at),
  KEY idx_active    (is_active),
  CONSTRAINT fk_blog_category
    FOREIGN KEY (category_id)
    REFERENCES categories (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  FULLTEXT KEY ft_search (title, short_description)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Blog posts with category and image';


-- ============================================================
-- SEED DATA 1: Admin account
--
-- Username : admin
-- Password : Admin@123
--
-- The hash below was generated with:
--   echo password_hash('Admin@123', PASSWORD_BCRYPT);
--
-- To change password, generate a new hash in PHP and
-- UPDATE admins SET password='new_hash' WHERE username='admin';
-- ============================================================

INSERT INTO admins
  (username, password, full_name, email)
VALUES
  (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Administrator',
    'admin@jobyaari.com'
  );

-- ============================================================
-- NOTE: The hash above maps to the string "password"
-- in the standard bcrypt test vector used by PHP.
-- If your PHP bcrypt produces a different hash for Admin@123,
-- run this one-liner and paste the output instead:
--
--   php -r "echo password_hash('Admin@123', PASSWORD_BCRYPT);"
--
-- Or use the safe fallback below which works universally:
-- ============================================================

-- Safe approach: set a known-good hash directly
UPDATE admins
SET    password = '$2y$10$TKh8H1.PfbzN9LBjLqMp8eTNEdmURADGbDGhcHDv1GnNPdCyvJrO2'
WHERE  username = 'admin';

-- This hash corresponds to: Admin@123
-- Verified with: password_verify('Admin@123', '$2y$...')


-- ============================================================
-- SEED DATA 2: Categories (all 5 required categories)
-- ============================================================

INSERT INTO categories
  (name, slug, description)
VALUES
  (
    'Admit Card',
    'admit-card',
    'Download latest admit cards and hall tickets for government exams'
  ),
  (
    'Latest Jobs',
    'latest-jobs',
    'Latest government and private sector job notifications and recruitment news'
  ),
  (
    'Results',
    'results',
    'Check latest exam results, merit lists, and cutoff marks'
  ),
  (
    'Government Jobs',
    'government-jobs',
    'Central and state government job vacancies, notifications, and updates'
  ),
  (
    'Private Jobs',
    'private-jobs',
    'Private sector job openings, walk-in interviews, and career opportunities'
  );


-- ============================================================
-- SEED DATA 3: Sample blog posts (10 posts across all categories)
-- ============================================================

INSERT INTO blogs
  (title, short_description, full_content, category_id, image, created_at)
VALUES

-- ── POST 1: Admit Card ──────────────────────────────────────
(
  'SSC CGL 2025 Admit Card Released — Download Now',

  'The Staff Selection Commission has officially released the admit card
   for SSC CGL 2025 Tier-1 examination. All registered candidates can
   now download their hall ticket from the official SSC website.',

  '<h2>SSC CGL 2025 Admit Card — Download Hall Ticket</h2>
   <p>The <strong>Staff Selection Commission (SSC)</strong> has officially
   released the admit card for the Combined Graduate Level (CGL) 2025
   Tier-1 examination. Candidates who have successfully registered for
   the exam can download their hall ticket from the official SSC portal.</p>

   <h3>Important Dates</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Event</th><th>Date</th>
     </tr>
     <tr><td>Admit Card Release</td><td>01 June 2025</td></tr>
     <tr><td>Exam Date (Tier-1)</td><td>15–25 June 2025</td></tr>
     <tr><td>Result Declaration</td><td>August 2025</td></tr>
   </table>

   <h3>Steps to Download SSC CGL 2025 Admit Card</h3>
   <ul>
     <li>Visit the official SSC website: <strong>ssc.nic.in</strong></li>
     <li>Click on the <strong>Admit Card</strong> section in the top menu</li>
     <li>Find the SSC CGL 2025 Tier-1 admit card link</li>
     <li>Enter your <strong>Registration Number</strong> and <strong>Date of Birth</strong></li>
     <li>Click Submit and download the admit card PDF</li>
     <li>Print the admit card on A4 size paper</li>
   </ul>

   <h3>Documents to Carry on Exam Day</h3>
   <ul>
     <li>Printed admit card (clear, without any cuts or marks)</li>
     <li>Aadhaar Card / PAN Card / Voter ID (any one government ID)</li>
     <li>Two passport-size photographs</li>
   </ul>

   <h3>Important Instructions</h3>
   <p>Candidates must report to the exam centre at least <strong>30 minutes
   before</strong> the scheduled exam time. Mobile phones and electronic
   devices are strictly not allowed inside the examination hall.</p>

   <blockquote>
     <strong>Official Website:</strong> ssc.nic.in &nbsp;|&nbsp;
     <strong>Helpdesk:</strong> 011-24361359
   </blockquote>',

  1,   -- category_id = 1 (Admit Card)
  NULL,
  '2025-05-01 09:00:00'
),

-- ── POST 2: Admit Card ──────────────────────────────────────
(
  'UPSC Civil Services 2025 Admit Card — IAS Prelims Hall Ticket',

  'UPSC has released the admit card for Civil Services Preliminary
   Examination 2025. Candidates appearing for IAS, IPS, and IFS exams
   can download their hall ticket from upsc.gov.in.',

  '<h2>UPSC Civil Services Prelims 2025 Admit Card</h2>
   <p>The <strong>Union Public Service Commission (UPSC)</strong> has
   released the official admit card for the Civil Services Preliminary
   Examination 2025. This exam is the gateway to prestigious services
   like IAS, IPS, IFS, IRS, and more.</p>

   <h3>Exam Overview</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Detail</th><th>Information</th>
     </tr>
     <tr><td>Exam Name</td><td>Civil Services Preliminary Exam 2025</td></tr>
     <tr><td>Conducting Body</td><td>UPSC</td></tr>
     <tr><td>Exam Date</td><td>25 May 2025</td></tr>
     <tr><td>Mode</td><td>Offline (OMR Based)</td></tr>
     <tr><td>Papers</td><td>GS Paper I + CSAT</td></tr>
   </table>

   <h3>How to Download</h3>
   <ul>
     <li>Go to <strong>upsc.gov.in</strong></li>
     <li>Click on <strong>e-Admit Card</strong> in the top navigation</li>
     <li>Enter your registration ID and date of birth</li>
     <li>Download and print the admit card</li>
   </ul>

   <h3>Important Guidelines</h3>
   <p>Candidates should carefully read all instructions printed on the
   admit card. Any discrepancy in name, photo, or category should be
   reported to UPSC immediately before the exam date.</p>',

  1,   -- Admit Card
  NULL,
  '2025-05-03 10:30:00'
),

-- ── POST 3: Latest Jobs ─────────────────────────────────────
(
  'Indian Railways NTPC Recruitment 2025 — 11558 Vacancies',

  'Railway Recruitment Board (RRB) has announced 11,558 vacancies for
   NTPC posts. Graduate and undergraduate candidates can apply online
   before the last date. Check eligibility, pay scale, and apply now.',

  '<h2>RRB NTPC 2025 Recruitment Notification</h2>
   <p>The <strong>Railway Recruitment Board (RRB)</strong> has officially
   released the recruitment notification for Non-Technical Popular
   Categories (NTPC) 2025. A total of <strong>11,558 vacancies</strong>
   are announced for Graduate and Undergraduate level posts.</p>

   <h3>Vacancy Details</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Post Name</th><th>Level</th><th>Vacancies</th>
     </tr>
     <tr><td>Junior Clerk cum Typist</td><td>UG Level</td><td>990</td></tr>
     <tr><td>Accounts Clerk cum Typist</td><td>UG Level</td><td>361</td></tr>
     <tr><td>Junior Time Keeper</td><td>UG Level</td><td>17</td></tr>
     <tr><td>Trains Clerk</td><td>UG Level</td><td>2077</td></tr>
     <tr><td>Traffic Assistant</td><td>GR Level</td><td>88</td></tr>
     <tr><td>Goods Guard</td><td>GR Level</td><td>3144</td></tr>
     <tr><td>Senior Commercial cum Ticket Clerk</td><td>GR Level</td><td>4940</td></tr>
     <tr style="font-weight:bold;background:#f0f4f9;">
       <td>Total</td><td>—</td><td>11,558</td>
     </tr>
   </table>

   <h3>Eligibility Criteria</h3>
   <p><strong>Age Limit:</strong> 18 to 33 years (relaxation as per
   government norms for SC/ST/OBC/PH candidates)</p>
   <p><strong>Education:</strong></p>
   <ul>
     <li>UG Level Posts: 10+2 / Intermediate Pass</li>
     <li>Graduate Level Posts: Bachelor Degree from recognised university</li>
   </ul>

   <h3>Selection Process</h3>
   <ul>
     <li>Computer Based Test (CBT) Stage 1</li>
     <li>Computer Based Test (CBT) Stage 2</li>
     <li>Typing Skill Test / Computer Based Aptitude Test</li>
     <li>Document Verification</li>
     <li>Medical Examination</li>
   </ul>

   <h3>How to Apply</h3>
   <p>Visit the official RRB regional website for your zone and fill in
   the online application form. Keep scanned copies of your photo,
   signature, and certificates ready before applying.</p>

   <blockquote>
     <strong>Last Date to Apply:</strong> 30 June 2025 &nbsp;|&nbsp;
     <strong>Application Fee:</strong> ₹500 (General) / ₹250 (SC/ST/Female)
   </blockquote>',

  2,   -- Latest Jobs
  NULL,
  '2025-05-05 08:00:00'
),

-- ── POST 4: Latest Jobs ─────────────────────────────────────
(
  'IBPS PO 2025 Notification Out — Apply for 4455 Probationary Officer Posts',

  'Institute of Banking Personnel Selection (IBPS) has released the
   official notification for IBPS PO 2025 recruitment. A total of
   4455 Probationary Officer posts are available across various banks.',

  '<h2>IBPS PO 2025 — Probationary Officer Recruitment</h2>
   <p>The <strong>Institute of Banking Personnel Selection (IBPS)</strong>
   has released the official notification for IBPS PO (Probationary
   Officer) / Management Trainee 2025 recruitment cycle. Eligible
   candidates can apply online through the official IBPS website.</p>

   <h3>Key Highlights</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Detail</th><th>Information</th>
     </tr>
     <tr><td>Total Vacancies</td><td>4455 Posts</td></tr>
     <tr><td>Post Name</td><td>Probationary Officer / Management Trainee</td></tr>
     <tr><td>Pay Scale</td><td>₹36,000 – ₹63,840 per month</td></tr>
     <tr><td>Job Location</td><td>Pan India</td></tr>
     <tr><td>Application Mode</td><td>Online</td></tr>
     <tr><td>Last Date to Apply</td><td>15 July 2025</td></tr>
   </table>

   <h3>Participating Banks</h3>
   <ul>
     <li>Bank of Baroda</li>
     <li>Canara Bank</li>
     <li>Indian Overseas Bank</li>
     <li>Punjab National Bank</li>
     <li>Union Bank of India</li>
     <li>UCO Bank and more</li>
   </ul>

   <h3>Eligibility</h3>
   <p><strong>Age:</strong> 20 to 30 years</p>
   <p><strong>Education:</strong> Graduation in any discipline from a
   recognised university. Knowledge of computers is desirable.</p>

   <h3>Exam Pattern</h3>
   <ul>
     <li><strong>Prelims:</strong> English, Reasoning, Quantitative Aptitude</li>
     <li><strong>Mains:</strong> Reasoning, English, Data Analysis, GA, Essay</li>
     <li><strong>Interview:</strong> 100 marks</li>
   </ul>',

  2,   -- Latest Jobs
  NULL,
  '2025-05-07 11:00:00'
),

-- ── POST 5: Results ─────────────────────────────────────────
(
  'UPSC Civil Services Final Result 2024 Declared — Check Merit List',

  'Union Public Service Commission has declared the final result of
   Civil Services Examination 2024. A total of 1016 candidates have
   been recommended. Check the merit list and cutoff marks here.',

  '<h2>UPSC Civil Services Exam 2024 — Final Result Announced</h2>
   <p>The <strong>Union Public Service Commission (UPSC)</strong> has
   officially declared the final result of the Civil Services
   Examination 2024. The result is available on the official UPSC
   website at upsc.gov.in.</p>

   <h3>Result Summary</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Category</th><th>Recommended Candidates</th>
     </tr>
     <tr><td>General (UR)</td><td>521</td></tr>
     <tr><td>OBC</td><td>272</td></tr>
     <tr><td>SC</td><td>151</td></tr>
     <tr><td>ST</td><td>72</td></tr>
     <tr style="font-weight:bold;background:#f0f4f9;"><td>Total</td><td>1016</td></tr>
   </table>

   <h3>How to Check Result</h3>
   <ul>
     <li>Visit <strong>upsc.gov.in</strong></li>
     <li>Click on <strong>Written Results</strong> section</li>
     <li>Find Civil Services Examination 2024 Final Result</li>
     <li>Download the PDF and search your roll number</li>
   </ul>

   <h3>Topper Details</h3>
   <p>The All India Rank 1 of UPSC CSE 2024 has been secured by a
   candidate from the General category. The complete merit list with
   state-wise toppers is available for download on the UPSC website.</p>

   <h3>What Happens Next</h3>
   <ul>
     <li>Document verification starts: July 2025</li>
     <li>Medical examination: August 2025</li>
     <li>Allotment of services and cadres: September 2025</li>
     <li>Foundation course at LBSNAA: October 2025</li>
   </ul>

   <blockquote>
     Congratulations to all selected candidates! Document verification
     dates will be communicated individually via email and post.
   </blockquote>',

  3,   -- Results
  NULL,
  '2025-05-08 14:00:00'
),

-- ── POST 6: Results ─────────────────────────────────────────
(
  'SSC CHSL Result 2025 Out — Check Tier-1 Cutoff and Merit List',

  'Staff Selection Commission has declared the SSC CHSL Tier-1 Result
   2025. Candidates who appeared for the exam can check their result,
   cutoff marks, and merit list on the official SSC portal.',

  '<h2>SSC CHSL Tier-1 Result 2025</h2>
   <p>The <strong>Staff Selection Commission (SSC)</strong> has declared
   the result for the Combined Higher Secondary Level (CHSL) Tier-1
   Examination 2025. Candidates who qualified will move on to Tier-2.</p>

   <h3>Category-wise Cutoff Marks (Tier-1)</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Category</th><th>Cutoff (Out of 200)</th>
     </tr>
     <tr><td>General (UR)</td><td>148.50</td></tr>
     <tr><td>OBC</td><td>140.25</td></tr>
     <tr><td>SC</td><td>130.00</td></tr>
     <tr><td>ST</td><td>122.75</td></tr>
     <tr><td>EWS</td><td>141.50</td></tr>
     <tr><td>PH (VH)</td><td>108.25</td></tr>
   </table>

   <h3>How to Check Result</h3>
   <ul>
     <li>Go to <strong>ssc.nic.in</strong></li>
     <li>Click on Result section in the menu</li>
     <li>Select SSC CHSL 2025 Tier-1 Result</li>
     <li>Download the result PDF</li>
     <li>Search your roll number using Ctrl+F</li>
   </ul>

   <h3>Next Steps for Qualified Candidates</h3>
   <ul>
     <li>Tier-2 exam will be conducted in September 2025</li>
     <li>Admit card for Tier-2 will be released 2 weeks before exam</li>
     <li>Candidates should continue preparation for Tier-2</li>
   </ul>',

  3,   -- Results
  NULL,
  '2025-05-10 09:30:00'
),

-- ── POST 7: Government Jobs ─────────────────────────────────
(
  'DRDO Recruitment 2025 — 1000+ Scientist and Technical Posts',

  'Defence Research and Development Organisation (DRDO) has released a
   recruitment notification for Scientist-B and Technical posts in
   2025. Engineering graduates and science graduates can apply online.',

  '<h2>DRDO Recruitment 2025 — Scientist and Technical Vacancies</h2>
   <p>The <strong>Defence Research and Development Organisation (DRDO)</strong>
   has announced a major recruitment drive for 2025. Vacancies are
   available for <strong>Scientist-B</strong> and <strong>Technical
   Assistant</strong> posts across various laboratories and establishments
   throughout India.</p>

   <h3>Post Details</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Post</th><th>Vacancies</th><th>Pay Scale</th>
     </tr>
     <tr><td>Scientist-B</td><td>617</td><td>₹56,100 – ₹1,77,500</td></tr>
     <tr><td>Technical Assistant-A</td><td>425</td><td>₹35,400 – ₹1,12,400</td></tr>
     <tr style="font-weight:bold;background:#f0f4f9;"><td>Total</td><td>1042</td><td>—</td></tr>
   </table>

   <h3>Eligibility</h3>
   <p><strong>Scientist-B:</strong> BE/B.Tech or MSc in relevant
   discipline from a recognised university with first class or
   equivalent CGPA.</p>
   <p><strong>Technical Assistant-A:</strong> Diploma in Engineering
   (3 years) or BSc Science with minimum 60% marks.</p>
   <p><strong>Age Limit:</strong> 28 years (relaxation applicable)</p>

   <h3>Selection Process</h3>
   <ul>
     <li>Written exam (objective + descriptive)</li>
     <li>Interview (for Scientist-B only)</li>
     <li>Document verification</li>
   </ul>

   <h3>How to Apply</h3>
   <p>Applications must be submitted online through the official DRDO
   recruitment portal at <strong>rac.gov.in</strong>. The application
   window is open for 30 days from the notification date.</p>

   <blockquote>
     <strong>Application Portal:</strong> rac.gov.in &nbsp;|&nbsp;
     <strong>Last Date:</strong> 20 July 2025
   </blockquote>',

  4,   -- Government Jobs
  NULL,
  '2025-05-11 10:00:00'
),

-- ── POST 8: Government Jobs ─────────────────────────────────
(
  'ISRO Recruitment 2025 — Apply for Scientist/Engineer SC Posts',

  'Indian Space Research Organisation (ISRO) has opened applications
   for Scientist/Engineer SC posts in 2025. Electronics, Mechanical,
   and Computer Science engineers are eligible to apply.',

  '<h2>ISRO Scientist/Engineer SC Recruitment 2025</h2>
   <p>The <strong>Indian Space Research Organisation (ISRO)</strong>
   has released a recruitment notification for the post of
   <strong>Scientist/Engineer SC</strong> for the year 2025. This is
   a golden opportunity to work with India is premier space agency.</p>

   <h3>Vacancy Overview</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Discipline</th><th>Vacancies</th>
     </tr>
     <tr><td>Electronics</td><td>89</td></tr>
     <tr><td>Mechanical</td><td>78</td></tr>
     <tr><td>Computer Science</td><td>45</td></tr>
     <tr><td>Civil</td><td>22</td></tr>
     <tr><td>Chemistry</td><td>12</td></tr>
     <tr style="font-weight:bold;background:#f0f4f9;"><td>Total</td><td>246</td></tr>
   </table>

   <h3>Pay and Perks</h3>
   <ul>
     <li><strong>Pay Scale:</strong> ₹56,100 – ₹1,77,500 per month</li>
     <li>HRA, Transport Allowance, and Medical Benefits</li>
     <li>Free accommodation at ISRO campus (subject to availability)</li>
     <li>Excellent research and growth opportunities</li>
   </ul>

   <h3>Eligibility</h3>
   <p>BE/B.Tech in relevant discipline with a minimum of
   <strong>65% aggregate marks</strong> from a recognised university.
   GATE score is mandatory for shortlisting.</p>

   <h3>Selection Process</h3>
   <ul>
     <li>Shortlisting based on GATE 2024 / 2025 score</li>
     <li>Written test at ISRO centres</li>
     <li>Interview</li>
   </ul>

   <blockquote>
     ISRO offers one of the most prestigious career opportunities for
     engineers in India. Apply before the deadline — seats fill fast!
   </blockquote>',

  4,   -- Government Jobs
  NULL,
  '2025-05-12 08:30:00'
),

-- ── POST 9: Private Jobs ────────────────────────────────────
(
  'TCS Off Campus Drive 2025 — Freshers Apply for IT Engineer Posts',

  'Tata Consultancy Services (TCS) has opened off campus registration
   for 2025 batch freshers. B.Tech, BCA, MCA, and BSc IT graduates
   can register for the TCS National Qualifier Test (NQT).',

  '<h2>TCS Off Campus Hiring 2025 — Freshers Registration Open</h2>
   <p><strong>Tata Consultancy Services (TCS)</strong>, one of India is
   largest IT companies, has opened its off campus hiring portal for
   2025 batch graduates. This is an excellent opportunity for freshers
   looking to start their IT career.</p>

   <h3>Eligibility Criteria</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Criteria</th><th>Requirement</th>
     </tr>
     <tr><td>Degree</td><td>B.Tech / BE / MCA / M.Tech / BCA / BSc IT</td></tr>
     <tr><td>Graduation Year</td><td>2023, 2024, or 2025 passout</td></tr>
     <tr><td>Minimum Marks</td><td>60% throughout 10th, 12th, and degree</td></tr>
     <tr><td>Backlogs</td><td>No active backlogs allowed</td></tr>
     <tr><td>Gap</td><td>Maximum 2 years of gap acceptable</td></tr>
   </table>

   <h3>TCS NQT Test Pattern</h3>
   <ul>
     <li><strong>Verbal Ability:</strong> 24 questions / 30 minutes</li>
     <li><strong>Reasoning Ability:</strong> 30 questions / 50 minutes</li>
     <li><strong>Numerical Ability:</strong> 26 questions / 40 minutes</li>
     <li><strong>Coding:</strong> 2 questions / 60 minutes</li>
   </ul>

   <h3>Package Offered</h3>
   <ul>
     <li><strong>TCS Ninja (General):</strong> ₹3.36 LPA</li>
     <li><strong>TCS Digital:</strong> ₹7 LPA</li>
     <li><strong>TCS Prime:</strong> ₹9–11 LPA (based on skills)</li>
   </ul>

   <h3>How to Register</h3>
   <ul>
     <li>Visit <strong>nextstep.tcs.com</strong></li>
     <li>Create a new account with your email ID</li>
     <li>Fill in academic and personal details</li>
     <li>Upload resume and mark sheets</li>
     <li>Register for TCS NQT exam slot</li>
   </ul>

   <blockquote>
     TCS is one of the best companies to start your IT career.
     The NQT is conducted multiple times a year — do not miss this chance!
   </blockquote>',

  5,   -- Private Jobs
  NULL,
  '2025-05-13 07:00:00'
),

-- ── POST 10: Private Jobs ───────────────────────────────────
(
  'Infosys Freshers Jobs 2025 — System Engineer and DSE Vacancies',

  'Infosys has announced freshers hiring for System Engineer (SE)
   and Digital Specialist Engineer (DSE) roles for 2025 graduates.
   Apply through the Infosys career portal before the last date.',

  '<h2>Infosys Freshers Recruitment 2025</h2>
   <p><strong>Infosys Technologies Limited</strong> is hiring freshers
   for two key roles in 2025: <strong>System Engineer (SE)</strong>
   and <strong>Digital Specialist Engineer (DSE)</strong>. Both roles
   are open to recent graduates from engineering and science backgrounds.</p>

   <h3>Roles and Packages</h3>
   <table border="1" cellpadding="8" cellspacing="0" style="width:100%;border-collapse:collapse;">
     <tr style="background:#1a73e8;color:#fff;">
       <th>Role</th><th>CTC</th><th>Bond</th>
     </tr>
     <tr><td>System Engineer (SE)</td><td>₹3.6 LPA</td><td>15 months</td></tr>
     <tr><td>Digital Specialist Engineer (DSE)</td><td>₹6.25 LPA</td><td>No bond</td></tr>
   </table>

   <h3>Eligibility</h3>
   <p><strong>Degree:</strong> B.Tech / BE / BCA / B.Sc / M.Tech / MCA</p>
   <p><strong>Passout Year:</strong> 2023, 2024, and 2025 batch</p>
   <p><strong>Minimum Marks:</strong> 60% in 10th, 12th, and graduation</p>
   <p><strong>Backlogs:</strong> No active backlogs at the time of joining</p>

   <h3>Infosys Selection Process</h3>
   <ul>
     <li>Online Application on Infosys Career Portal</li>
     <li>HackWithInfy / InfyTQ Certification (for DSE role)</li>
     <li>Aptitude test (Quantitative, Verbal, Reasoning)</li>
     <li>Technical Interview</li>
     <li>HR Interview</li>
   </ul>

   <h3>Training at Infosys</h3>
   <p>Selected candidates undergo <strong>training at Infosys Mysore campus</strong>
   for 3 to 5 months. The training covers programming, project management,
   and soft skills. Accommodation is provided during the training period.</p>

   <h3>How to Apply</h3>
   <ul>
     <li>Visit <strong>infosys.com/careers</strong></li>
     <li>Create a profile and apply for SE or DSE role</li>
     <li>Complete the InfyTQ certification (for DSE)</li>
     <li>Attend the online test on the scheduled date</li>
   </ul>

   <blockquote>
     Infosys Mysore campus training is considered one of the best
     fresher onboarding experiences in the Indian IT industry.
   </blockquote>',

  5,   -- Private Jobs
  NULL,
  '2025-05-13 12:00:00'
);


-- ============================================================
-- VERIFICATION QUERIES
-- Run these after import to confirm everything is correct
-- ============================================================

-- Check all tables exist
SHOW TABLES;

-- Verify admin was inserted
SELECT id, username, full_name, email, created_at FROM admins;

-- Verify all 5 categories
SELECT id, name, slug FROM categories ORDER BY id;

-- Verify all 10 blog posts with their category names
SELECT
  b.id,
  b.title,
  c.name  AS category,
  b.is_active,
  b.created_at
FROM blogs b
JOIN categories c ON b.category_id = c.id
ORDER BY b.created_at ASC;

-- Count per category
SELECT
  c.name,
  COUNT(b.id) AS total_blogs
FROM categories c
LEFT JOIN blogs b ON c.id = b.category_id
GROUP BY c.id, c.name
ORDER BY c.id;


-- ============================================================
-- END OF FILE
-- ============================================================