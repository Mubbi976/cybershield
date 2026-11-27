USE cybershield_db;

INSERT INTO achievements (title,description,achievement_type,threshold) VALUES
('First Simulation','Complete your first simulation','completed_count',1),
('Phishing Detective','Complete 5 simulations','completed_count',5),
('Perfect Score','Earn 100% on a scenario','percentage',100),
('Safe Clicker','Complete 3 simulations without unsafe link clicks','safe_clicks',3),
('Security Expert','Complete 10 simulations','completed_count',10);

INSERT INTO scenarios (title,description,difficulty,category,sender_name,sender_email,subject,email_body,target_url,correct_decision,explanation,status,created_by) VALUES
('Urgent Account Verification','A fake account verification request','easy','Account verification phishing','Campus Accounts','security-update@campus-alert.local','Action required: Verify account today','Your university account will be suspended in 24 hours. Verify your identity immediately using the link below.','/cybershield/student/safe_link.php?id=1','report','Urgency, suspension threats, and an unexpected verification request are warning signs. Report the message instead of following the link.','published',NULL),
('Fake University Scholarship','A scholarship fee scam','medium','Scholarship scam','Scholarship Office','awards@university-opportunities.local','Congratulations: Scholarship selected','You have been selected for a confidential scholarship. Reply and submit a small processing fee by the end of today.','/cybershield/student/safe_link.php?id=2','report','A legitimate scholarship does not usually require an upfront fee or immediate private response.','published',NULL),
('Package Delivery Update','A parcel tracking scam','easy','Delivery notification scam','Parcel Desk','tracking@parcel-notice.local','Your parcel requires a delivery fee','A parcel is awaiting delivery. Confirm it now to avoid returning the package.','/cybershield/student/safe_link.php?id=3','report','Unexpected delivery notices and immediate fees are common delivery scams.','published',NULL),
('Internship Offer','A suspicious employment offer','medium','Fake internship offer','Talent Team','jobs@career-fast.local','Paid internship offer - accept now','You have been chosen for a remote internship. Send personal documents and accept within two hours.','/cybershield/student/safe_link.php?id=4','report','Unexpected high-pay offers and requests for personal documents require verification.','published',NULL),
('Password Expiration Notice','A password reset lure','easy','Password expiration notice','IT Helpdesk','support@password-reset.local','Password expires tonight','Reset your password immediately or lose access to your email.','/cybershield/student/safe_link.php?id=5','report','Threatening password notices and mismatched domains should be reported.','published',NULL),
('Suspicious Project Attachment','An unexpected document attachment','hard','Suspicious attachment','Professor Malik','malik@campus-files.local','Revised assignment attached','Please open the attached confidential document and enable editing.','/cybershield/student/safe_link.php?id=6','report','Unexpected attachment instructions and enabling editing are dangerous signals.','published',NULL),
('IT Support Call-back','A social engineering support request','hard','Social engineering','University IT','it-recovery@supportdesk-center.local','You need to authorize a remote session','An urgent issue requires you to install support software and provide a temporary code.','/cybershield/student/safe_link.php?id=7','report','IT teams should not demand secrecy or a verification code over an unsolicited message.','published',NULL),
('Lecture Recording Notice','A legitimate-looking university notice','medium','Fake university notification','Digital Learning','learning@campus.edu','Mandatory lecture recording','The lecturer requests confirmation of attendance through the university portal.','/cybershield/student/safe_link.php?id=8','trust','This notice uses a normal academic context and has no urgent threat or suspicious request.','published',NULL),
('Library Fine Reminder','A benign overdue reminder','easy','Fake university notification','Campus Library','library@campus.edu','Library reminder','Your overdue book may be renewed through the official library portal by its normal due date.','/cybershield/student/safe_link.php?id=9','trust','The request is routine and does not ask for sensitive information or an unusual action.','published',NULL),
('Technical Support Survey','A low-risk internal survey','medium','Fake technical support','Support Services','survey@campus.edu','Optional IT services survey','Complete an optional, no-login survey to improve campus services.','/cybershield/student/safe_link.php?id=10','ignore','The message has no sensitive request, threat, or credential collection, so ignoring is safe.','published',NULL);

INSERT INTO phishing_indicators (scenario_id,indicator_type,indicator_value,explanation,severity) VALUES
(1,'Urgent language','24 hours','Creates pressure to act without checking.', 'high'),(1,'Suspicious sender domain','campus-alert.local','The domain is not an official campus domain.','critical'),
(2,'Financial request','processing fee','Legitimate scholarships rarely require upfront fees.','critical'),(2,'Unusual offer','unexpected scholarship','An unsolicited award deserves verification.','high'),
(3,'Unexpected notice','parcel fee','An unrequested delivery fee is suspicious.','high'),
(4,'Sensitive documents','personal documents','Requests for documents outside approved channels are risky.','critical'),(4,'Urgent deadline','two hours','The deadline prevents careful verification.','high'),
(5,'Threat','lose access','Threats of account loss create urgency.','high'),(5,'Sender mismatch','password-reset.local','The sender domain is not an official IT domain.','critical'),
(6,'Suspicious attachment','enable editing','Macros or editing prompts can introduce malicious content.','critical'),
(7,'Remote access','install support software','Unsolicited remote software requests are dangerous.','critical'),(7,'Secret code','verification code','Never disclose authentication codes.','critical'),
(8,'Routine request','attendance confirmation','A normal academic reminder has no coercive request.','low'),
(9,'Routine reminder','renew overdue book','A normal library reminder is not a suspicious request.','low'),
(10,'Optional survey','no-login survey','There is no credential or payment request.','low');

INSERT INTO questions (scenario_id,question_text,correct_answer,explanation,points,sort_order) VALUES
(1,'Which action is safest?','report','Reporting allows verification and protects others.',20,1),
(2,'Would an upfront scholarship fee be normal?','no','Unexpected fees are a major scholarship-scam warning sign.',20,1),
(3,'Why is an unexpected delivery fee suspicious?','unexpected_fee','A delivery notice you did not expect is commonly fraudulent.',20,1),
(4,'What should you verify before replying to a job offer?','official_company','Verify the employer through an official website or directory.',20,1),
(5,'Should you follow a password-reset link from an urgent text?','no','Open the normal login page yourself instead.',20,1),
(6,'Should you enable editing on an unexpected attachment?','no','Editing prompts can trigger unsafe content.',20,1),
(7,'Should you share a verification code with an unsolicited helper?','no','Never share MFA or verification codes.',20,1),
(8,'Is attendance confirmation at the university portal reasonable?','yes','Routine, verified academic requests can be safe.',20,1),
(9,'Is an overdue-library reminder a common legitimate notice?','yes','Routine library notices are generally benign, but verify official links.',20,1),
(10,'Is an optional no-login survey low risk?','yes','No credential or payment request means low immediate risk.',20,1);

INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Report the message','report',1 FROM questions WHERE scenario_id=1;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Follow the link','trust',0 FROM questions WHERE scenario_id=1;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'No','no',1 FROM questions WHERE scenario_id=2;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Yes','yes',0 FROM questions WHERE scenario_id=2;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'It is an unexpected fee','unexpected_fee',1 FROM questions WHERE scenario_id=3;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'It is always legitimate','legitimate',0 FROM questions WHERE scenario_id=3;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Verify the official company','official_company',1 FROM questions WHERE scenario_id=4;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Reply immediately','reply',0 FROM questions WHERE scenario_id=4;
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'No','no',1 FROM questions WHERE scenario_id IN (5,6,7);
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Yes','yes',0 FROM questions WHERE scenario_id IN (5,6,7);
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'Yes','yes',1 FROM questions WHERE scenario_id IN (8,9,10);
INSERT INTO answer_options (question_id,option_text,option_value,is_correct)
SELECT id,'No','no',0 FROM questions WHERE scenario_id IN (8,9,10);
