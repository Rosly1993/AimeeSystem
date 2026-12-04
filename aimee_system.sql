/*
 Navicat Premium Dump SQL

 Source Server         : 10.216.128.56- Acta Dynamic Traceability
 Source Server Type    : MySQL
 Source Server Version : 101115 (10.11.15-MariaDB)
 Source Host           : 10.216.128.56:3306
 Source Schema         : aimee_system

 Target Server Type    : MySQL
 Target Server Version : 101115 (10.11.15-MariaDB)
 File Encoding         : 65001

 Date: 04/12/2026 10:12:14
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for academic_years
-- ----------------------------
DROP TABLE IF EXISTS `academic_years`;
CREATE TABLE `academic_years`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `school_year` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `semester` enum('Full Year','1st Semester','2nd Semester','Summer') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1st Semester',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of academic_years
-- ----------------------------
INSERT INTO `academic_years` VALUES (1, '2026-2027', '1st Semester', 1, '2026-11-25 11:34:25', NULL);
INSERT INTO `academic_years` VALUES (2, '2026-2027', '2nd Semester', 0, '2026-11-25 11:34:25', NULL);
INSERT INTO `academic_years` VALUES (3, '2026-2027', 'Full Year', 0, '2026-11-26 10:29:30', NULL);
INSERT INTO `academic_years` VALUES (4, '2026-2027', 'Summer', 0, '2026-11-26 10:29:30', NULL);

-- ----------------------------
-- Table structure for document_requests
-- ----------------------------
DROP TABLE IF EXISTS `document_requests`;
CREATE TABLE `document_requests`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_no` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `student_id` int UNSIGNED NOT NULL,
  `enrollment_id` int UNSIGNED NULL DEFAULT NULL,
  `document_type` enum('Copy of Grades','Transcript of Records (TOR)','Diploma','Certificate of Enrollment','Good Moral Certificate') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `purpose` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `copies` int NOT NULL DEFAULT 1,
  `proof_of_payment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `payment_ref_no` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `status` enum('Pending Verification','Processing','Ready for Pickup','Released','Rejected') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending Verification',
  `registrar_remarks` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `processed_by` int UNSIGNED NULL DEFAULT NULL,
  `released_at` datetime NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `request_no`(`request_no` ASC) USING BTREE,
  INDEX `document_requests_student_id_foreign`(`student_id` ASC) USING BTREE,
  INDEX `document_requests_processed_by_foreign`(`processed_by` ASC) USING BTREE,
  INDEX `document_requests_enrollment_id_foreign`(`enrollment_id` ASC) USING BTREE,
  CONSTRAINT `document_requests_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `document_requests_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `document_requests_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of document_requests
-- ----------------------------
INSERT INTO `document_requests` VALUES (1, 'DOC-2026-00001', 1, NULL, 'Copy of Grades', 'test', 1, 'uploads/payment_proofs/proof_1_1796210949_6a19fe9e0a05e42680f8.png', '123-098', 'Ready for Pickup', 'claim na', 2, NULL, '2026-12-02 11:29:09', '2026-12-02 11:30:33');
INSERT INTO `document_requests` VALUES (2, 'DOC-2026-00002', 1, 2, 'Good Moral Certificate', 'test', 1, 'uploads/payment_proofs/proof_1_1796211489_3975fff0483da7abea1f.pdf', '123-098', 'Processing', NULL, 1, NULL, '2026-12-02 11:38:09', '2026-12-02 11:39:22');

-- ----------------------------
-- Table structure for enrollment_subjects
-- ----------------------------
DROP TABLE IF EXISTS `enrollment_subjects`;
CREATE TABLE `enrollment_subjects`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `enrollment_id` int UNSIGNED NOT NULL,
  `teacher_load_id` int UNSIGNED NOT NULL,
  `final_grade` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `enrollment_subjects_enrollment_id_foreign`(`enrollment_id` ASC) USING BTREE,
  INDEX `enrollment_subjects_teacher_load_id_foreign`(`teacher_load_id` ASC) USING BTREE,
  CONSTRAINT `enrollment_subjects_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `enrollment_subjects_teacher_load_id_foreign` FOREIGN KEY (`teacher_load_id`) REFERENCES `teacher_loads` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of enrollment_subjects
-- ----------------------------
INSERT INTO `enrollment_subjects` VALUES (1, 2, 1, NULL, '2026-12-02 11:54:45', '2026-12-02 11:54:45');

-- ----------------------------
-- Table structure for enrollments
-- ----------------------------
DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `enrollment_no` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `student_id` int UNSIGNED NOT NULL,
  `academic_year_id` int UNSIGNED NOT NULL,
  `grade_level_id` int UNSIGNED NOT NULL,
  `program_id` int UNSIGNED NULL DEFAULT NULL,
  `section_id` int UNSIGNED NULL DEFAULT NULL,
  `enrollment_type` enum('New','Old','Transferee') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'New',
  `status` enum('Pending','Assessed','Enrolled','Cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `remarks` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `enrolled_by` int UNSIGNED NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `enrollment_no`(`enrollment_no` ASC) USING BTREE,
  INDEX `enrollments_student_id_foreign`(`student_id` ASC) USING BTREE,
  INDEX `enrollments_academic_year_id_foreign`(`academic_year_id` ASC) USING BTREE,
  INDEX `enrollments_grade_level_id_foreign`(`grade_level_id` ASC) USING BTREE,
  INDEX `enrollments_program_id_foreign`(`program_id` ASC) USING BTREE,
  INDEX `enrollments_section_id_foreign`(`section_id` ASC) USING BTREE,
  INDEX `enrollments_enrolled_by_foreign`(`enrolled_by` ASC) USING BTREE,
  CONSTRAINT `enrollments_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `enrollments_enrolled_by_foreign` FOREIGN KEY (`enrolled_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `enrollments_grade_level_id_foreign` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_levels` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `enrollments_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `enrollments_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of enrollments
-- ----------------------------
INSERT INTO `enrollments` VALUES (2, 'ENR-2026-00001', 1, 1, 16, 4, NULL, 'New', 'Enrolled', NULL, 1, '2026-11-26 10:38:44', '2026-11-26 10:38:44');

-- ----------------------------
-- Table structure for fee_schedules
-- ----------------------------
DROP TABLE IF EXISTS `fee_schedules`;
CREATE TABLE `fee_schedules`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `grade_level_id` int UNSIGNED NOT NULL,
  `program_id` int UNSIGNED NULL DEFAULT NULL,
  `tuition_per_unit` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `base_tuition` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `misc_fee` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `other_fees` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `fee_schedules_grade_level_id_foreign`(`grade_level_id` ASC) USING BTREE,
  INDEX `fee_schedules_program_id_foreign`(`program_id` ASC) USING BTREE,
  CONSTRAINT `fee_schedules_grade_level_id_foreign` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fee_schedules_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of fee_schedules
-- ----------------------------
INSERT INTO `fee_schedules` VALUES (1, 16, NULL, 650.00, 0.00, 3200.00, 1500.00, '2026-11-26 10:41:08', NULL);
INSERT INTO `fee_schedules` VALUES (2, 17, NULL, 650.00, 0.00, 3200.00, 1500.00, '2026-11-26 10:41:08', NULL);
INSERT INTO `fee_schedules` VALUES (3, 18, NULL, 650.00, 0.00, 3200.00, 1500.00, '2026-11-26 10:41:08', NULL);
INSERT INTO `fee_schedules` VALUES (4, 19, NULL, 650.00, 0.00, 3200.00, 1500.00, '2026-11-26 10:41:08', NULL);

-- ----------------------------
-- Table structure for grade_levels
-- ----------------------------
DROP TABLE IF EXISTS `grade_levels`;
CREATE TABLE `grade_levels`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `department` enum('Daycare','Preschool','Elementary','Junior High','Senior High','College') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT 1,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 20 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of grade_levels
-- ----------------------------
INSERT INTO `grade_levels` VALUES (16, 'College', '1st Year College', 16, NULL, NULL);
INSERT INTO `grade_levels` VALUES (17, 'College', '2nd Year College', 17, NULL, NULL);
INSERT INTO `grade_levels` VALUES (18, 'College', '3rd Year College', 18, NULL, NULL);
INSERT INTO `grade_levels` VALUES (19, 'College', '4th Year College', 19, NULL, NULL);

-- ----------------------------
-- Table structure for grade_levels_copy1
-- ----------------------------
DROP TABLE IF EXISTS `grade_levels_copy1`;
CREATE TABLE `grade_levels_copy1`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `department` enum('Daycare','Preschool','Elementary','Junior High','Senior High','College') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `level_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT 1,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 20 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of grade_levels_copy1
-- ----------------------------
INSERT INTO `grade_levels_copy1` VALUES (1, 'Daycare', 'Daycare', 1, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (2, 'Preschool', 'Nursery', 2, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (3, 'Preschool', 'Kindergarten', 3, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (4, 'Elementary', 'Grade 1', 4, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (5, 'Elementary', 'Grade 2', 5, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (6, 'Elementary', 'Grade 3', 6, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (7, 'Elementary', 'Grade 4', 7, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (8, 'Elementary', 'Grade 5', 8, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (9, 'Elementary', 'Grade 6', 9, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (10, 'Junior High', 'Grade 7', 10, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (11, 'Junior High', 'Grade 8', 11, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (12, 'Junior High', 'Grade 9', 12, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (13, 'Junior High', 'Grade 10', 13, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (14, 'Senior High', 'Grade 11', 14, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (15, 'Senior High', 'Grade 12', 15, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (16, 'College', '1st Year College', 16, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (17, 'College', '2nd Year College', 17, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (18, 'College', '3rd Year College', 18, NULL, NULL);
INSERT INTO `grade_levels_copy1` VALUES (19, 'College', '4th Year College', 19, NULL, NULL);

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '2026-11-25-111552', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1795605594, 1);
INSERT INTO `migrations` VALUES (2, '2026-11-25-113333', 'App\\Database\\Migrations\\CreateAcademicAndStudentTables', 'default', 'App', 1795606438, 2);
INSERT INTO `migrations` VALUES (3, '2026-11-25-115102', 'App\\Database\\Migrations\\CreateEnrollmentsTable', 'default', 'App', 1795607478, 3);
INSERT INTO `migrations` VALUES (4, '2026-11-26-103257', 'App\\Database\\Migrations\\CreateSubjectsAndLoadsTables', 'default', 'App', 1795689201, 4);
INSERT INTO `migrations` VALUES (5, '2026-11-26-104001', 'App\\Database\\Migrations\\CreateAccountingTables', 'default', 'App', 1795689643, 5);
INSERT INTO `migrations` VALUES (6, '2026-11-26-112635', 'App\\Database\\Migrations\\AddProfileImageToUsers', 'default', 'App', 1795692425, 6);
INSERT INTO `migrations` VALUES (7, '2026-12-02-112029', 'App\\Database\\Migrations\\CreateDocumentRequestsTable', 'default', 'App', 1796210462, 7);
INSERT INTO `migrations` VALUES (8, '2026-12-02-113440', 'App\\Database\\Migrations\\AddEnrollmentIdToDocumentRequests', 'default', 'App', 1796211298, 8);

-- ----------------------------
-- Table structure for payments
-- ----------------------------
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `or_number` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `enrollment_id` int UNSIGNED NOT NULL,
  `amount_paid` decimal(10, 2) NOT NULL,
  `payment_method` enum('Cash','GCash','Bank Transfer','Check') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Cash',
  `reference_no` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `payment_date` date NOT NULL,
  `remarks` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `received_by` int UNSIGNED NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `or_number`(`or_number` ASC) USING BTREE,
  INDEX `payments_enrollment_id_foreign`(`enrollment_id` ASC) USING BTREE,
  INDEX `payments_received_by_foreign`(`received_by` ASC) USING BTREE,
  CONSTRAINT `payments_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `payments_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of payments
-- ----------------------------

-- ----------------------------
-- Table structure for programs
-- ----------------------------
DROP TABLE IF EXISTS `programs`;
CREATE TABLE `programs`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `department` enum('Senior High','College') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `code`(`code` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of programs
-- ----------------------------
INSERT INTO `programs` VALUES (1, 'Senior High', 'STEM', 'Science, Technology, Engineering, and Mathematics', 1, NULL, NULL);
INSERT INTO `programs` VALUES (2, 'Senior High', 'ABM', 'Accountancy, Business, and Management', 1, NULL, NULL);
INSERT INTO `programs` VALUES (3, 'Senior High', 'HUMSS', 'Humanities and Social Sciences', 1, NULL, NULL);
INSERT INTO `programs` VALUES (4, 'College', 'BSIT', 'Bachelor of Science in Information Technology', 1, NULL, NULL);
INSERT INTO `programs` VALUES (5, 'College', 'BSBA', 'Bachelor of Science in Business Administration', 1, NULL, NULL);
INSERT INTO `programs` VALUES (6, 'College', 'BSED', 'Bachelor of Secondary Education', 1, NULL, NULL);

-- ----------------------------
-- Table structure for sections
-- ----------------------------
DROP TABLE IF EXISTS `sections`;
CREATE TABLE `sections`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `grade_level_id` int UNSIGNED NOT NULL,
  `program_id` int UNSIGNED NULL DEFAULT NULL,
  `section_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `max_capacity` int NOT NULL DEFAULT 40,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `sections_grade_level_id_foreign`(`grade_level_id` ASC) USING BTREE,
  INDEX `sections_program_id_foreign`(`program_id` ASC) USING BTREE,
  CONSTRAINT `sections_grade_level_id_foreign` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sections_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of sections
-- ----------------------------
INSERT INTO `sections` VALUES (1, 16, 4, '1', 40, '2026-12-02 11:55:38', '2026-12-02 11:55:38');

-- ----------------------------
-- Table structure for student_assessments
-- ----------------------------
DROP TABLE IF EXISTS `student_assessments`;
CREATE TABLE `student_assessments`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `enrollment_id` int UNSIGNED NOT NULL,
  `tuition_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `misc_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `other_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `assessed_by` int UNSIGNED NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `enrollment_id`(`enrollment_id` ASC) USING BTREE,
  INDEX `student_assessments_assessed_by_foreign`(`assessed_by` ASC) USING BTREE,
  CONSTRAINT `student_assessments_assessed_by_foreign` FOREIGN KEY (`assessed_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `student_assessments_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of student_assessments
-- ----------------------------

-- ----------------------------
-- Table structure for students
-- ----------------------------
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NULL DEFAULT NULL,
  `student_no` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lrn` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `student_type` enum('New','Old','Transferee') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'New',
  `first_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `middle_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `last_name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `suffix` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `gender` enum('Male','Female') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `birth_date` date NOT NULL,
  `contact_no` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
  `guardian_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `guardian_contact` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `previous_school` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `last_grade_completed` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `student_no`(`student_no` ASC) USING BTREE,
  INDEX `students_user_id_foreign`(`user_id` ASC) USING BTREE,
  CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of students
-- ----------------------------
INSERT INTO `students` VALUES (1, 6, '2026-00001', NULL, 'Old', 'ROSLY', 'BARLONGAY', 'RAPADA', NULL, 'Male', '2026-09-02', '1119111', 'TEST@GMAIL.COM', 'TEST', 'TEST GUARDIAN', '1119111-1', NULL, NULL, '2026-11-25 11:41:20', '2026-11-26 11:02:11');

-- ----------------------------
-- Table structure for subjects
-- ----------------------------
DROP TABLE IF EXISTS `subjects`;
CREATE TABLE `subjects`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `subject_code` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `subject_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `units` decimal(4, 1) NOT NULL DEFAULT 3.0,
  `grade_level_id` int UNSIGNED NOT NULL,
  `program_id` int UNSIGNED NULL DEFAULT NULL,
  `semester` enum('Full Year','1st Semester','2nd Semester','Summer') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1st Semester',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `subjects_grade_level_id_foreign`(`grade_level_id` ASC) USING BTREE,
  INDEX `subjects_program_id_foreign`(`program_id` ASC) USING BTREE,
  CONSTRAINT `subjects_grade_level_id_foreign` FOREIGN KEY (`grade_level_id`) REFERENCES `grade_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `subjects_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of subjects
-- ----------------------------
INSERT INTO `subjects` VALUES (1, 'IT-101', 'Introduction to Computing', 3.0, 16, 4, '1st Semester', NULL, NULL);
INSERT INTO `subjects` VALUES (2, 'IT-102', 'Computer Programming 1', 3.0, 16, 4, '1st Semester', NULL, NULL);
INSERT INTO `subjects` VALUES (3, 'GE-101', 'Understanding the Self', 3.0, 16, 4, '1st Semester', NULL, NULL);

-- ----------------------------
-- Table structure for teacher_loads
-- ----------------------------
DROP TABLE IF EXISTS `teacher_loads`;
CREATE TABLE `teacher_loads`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `academic_year_id` int UNSIGNED NOT NULL,
  `subject_id` int UNSIGNED NOT NULL,
  `teacher_id` int UNSIGNED NULL DEFAULT NULL,
  `section_id` int UNSIGNED NULL DEFAULT NULL,
  `schedule` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `room` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `teacher_loads_academic_year_id_foreign`(`academic_year_id` ASC) USING BTREE,
  INDEX `teacher_loads_subject_id_foreign`(`subject_id` ASC) USING BTREE,
  INDEX `teacher_loads_teacher_id_foreign`(`teacher_id` ASC) USING BTREE,
  INDEX `teacher_loads_section_id_foreign`(`section_id` ASC) USING BTREE,
  CONSTRAINT `teacher_loads_academic_year_id_foreign` FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `teacher_loads_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `teacher_loads_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `teacher_loads_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of teacher_loads
-- ----------------------------
INSERT INTO `teacher_loads` VALUES (1, 1, 1, 4, NULL, 'MWF 8:00 -9:00', 'Room201', '2026-12-02 11:54:22', '2026-12-02 11:54:22');

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `full_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `profile_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','registrar','accounting','teacher','student') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'registrar',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin', 'System Administrator', 'admin@aimeesystem.test', 'uploads/avatars/avatar_1_1795692666_3b33e5c789c8b9c6684b.jpg', '$2y$12$tdIDZKwIAotyvWHvnJ5nXOSUAlL1s9FfjJ/FGHftRlwX5YihVGvSe', 'admin', 1, '2026-11-25 11:21:06', '2026-11-26 11:31:06');
INSERT INTO `users` VALUES (2, 'registrar', 'Head Registrar', 'registrar@aimeesystem.test', NULL, '$2y$12$2h9v5qzyJaFJyxMSFIBwGuFoTklXAOHIglduJIsrTgTg22eQuEuje', 'registrar', 1, '2026-11-25 11:21:06', NULL);
INSERT INTO `users` VALUES (3, 'prof.santos', 'Prof. Maria Santos', 'santos@aimeesystem.test', NULL, '$2y$12$J9OiFN6XyEqcVLYg8ZOrWuSn..hbuSvpfdxUc1WuHJt7BG3MU3LhO', 'teacher', 1, '2026-11-26 10:33:47', '2026-11-26 11:08:51');
INSERT INTO `users` VALUES (4, 'prof.reyes', 'Engr. Carlo Reyes', 'reyes@aimeesystem.test', NULL, '$2y$12$4FNVld9qiizJd6aYyuab2edSr28UFkj9ezps3Lco77.yqAiFc7VEW', 'teacher', 1, '2026-11-26 10:33:47', NULL);
INSERT INTO `users` VALUES (5, 'accounting', 'Campus Cashier / Accounting', 'accounting@aimeesystem.test', NULL, '$2y$12$SoQn149qLf/quJttCdHZJ.KgJ1DNz1fWU2Fr6Ss5W2NHVb4rWNUOq', 'accounting', 1, '2026-11-26 10:41:08', NULL);
INSERT INTO `users` VALUES (6, '2026-00001', 'ROSLY RAPADA', 'rosly.rapada1@nidec.com', NULL, '$2y$12$VLQYR0GUo1AAEKxA5eoPI.5fA1pKoIfIFG3MiC36Ox6UAEy1paTK6', 'student', 1, '2026-11-26 10:57:45', '2026-11-26 10:57:45');

SET FOREIGN_KEY_CHECKS = 1;
