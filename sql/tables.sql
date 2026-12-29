/*
Navicat MySQL Data Transfer

Source Server         : chineseaiapi
Source Server Version : 120304
Source Host           : 82.197.82.139:3306
Source Database       : u446521665_chineseaiapi

Target Server Type    : MYSQL
Target Server Version : 120304
File Encoding         : 65001

Date: 2026-12-27 17:58:53
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `kindergarten_account`
-- ----------------------------
DROP TABLE IF EXISTS `kindergarten_account`;
CREATE TABLE `kindergarten_account` (
  `sn` int(5) NOT NULL AUTO_INCREMENT,
  `account` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `password` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `privilege` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `classroom` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `status` tinyint(1) DEFAULT 1,
  `remember_token` varchar(64) DEFAULT '',
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of kindergarten_account
-- ----------------------------
INSERT INTO `kindergarten_account` VALUES ('1', 'admin', '0', 'admin', '', '1', 'ee967316dbaa6466f144abe89ced0299e3819e1b22df12b4266ee2ee95861126');
INSERT INTO `kindergarten_account` VALUES ('4', 'Disney', '0', 'classroom', '', '1', '');
INSERT INTO `kindergarten_account` VALUES ('5', 'Mickey', '0', 'kid', 'Disney', '1', '');
INSERT INTO `kindergarten_account` VALUES ('9', 'SS', '0', 'classroom', '', '1', '');
INSERT INTO `kindergarten_account` VALUES ('10', 'Minnie', '0', 'kid', 'Disney', '1', '');
INSERT INTO `kindergarten_account` VALUES ('11', 'Donald', '0', 'kid', 'Disney', '1', '');
INSERT INTO `kindergarten_account` VALUES ('12', 'Elmo', '0', 'kid', 'Disney', '1', '');
INSERT INTO `kindergarten_account` VALUES ('13', 'Abby', '0', 'kid', 'SS', '1', '');
INSERT INTO `kindergarten_account` VALUES ('17', 'test', '$2y$10$y6bXSXEG0O6tsziSVtX/xOA8ovUPUGq15LNxzvu1xCOn.kvzTlFfa', 'kid', 'SS', '1', '');

-- ----------------------------
-- Table structure for `kindergarten_info`
-- ----------------------------
DROP TABLE IF EXISTS `kindergarten_info`;
CREATE TABLE `kindergarten_info` (
  `sn` int(11) NOT NULL AUTO_INCREMENT,
  `account` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `classroom` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `nap` tinyint(1) DEFAULT 1,
  `poop` tinyint(1) DEFAULT 0,
  `note` varchar(1000) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `date` date DEFAULT NULL,
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of kindergarten_info
-- ----------------------------
INSERT INTO `kindergarten_info` VALUES ('28', 'Mickey', 'Disney', '0', '0', '', '2024-01-15');
INSERT INTO `kindergarten_info` VALUES ('29', 'Minnie', 'Disney', '1', '0', '', '2024-01-15');
INSERT INTO `kindergarten_info` VALUES ('30', 'Donald', 'Disney', '1', '0', '', '2024-01-15');
INSERT INTO `kindergarten_info` VALUES ('31', 'Elmo', 'SS', '1', '0', '', '2024-01-15');
INSERT INTO `kindergarten_info` VALUES ('32', 'Abby', 'SS', '1', '0', '', '2024-01-15');
INSERT INTO `kindergarten_info` VALUES ('33', 'Mickey', 'Disney', '1', '0', 'Good', '2024-01-16');
INSERT INTO `kindergarten_info` VALUES ('34', 'Minnie', 'Disney', '1', '0', 'Sad', '2024-01-16');
INSERT INTO `kindergarten_info` VALUES ('35', 'Donald', 'Disney', '1', '1', '', '2024-01-16');
INSERT INTO `kindergarten_info` VALUES ('36', 'Mickey', 'Disney', '1', '0', 'Good', '2024-01-18');
INSERT INTO `kindergarten_info` VALUES ('37', 'Minnie', 'Disney', '0', '1', 'Sad', '2024-01-18');
INSERT INTO `kindergarten_info` VALUES ('38', 'Donald', 'Disney', '1', '1', '', '2024-01-18');
INSERT INTO `kindergarten_info` VALUES ('39', 'Mickey', 'Disney', '1', '0', '', '2024-01-19');
INSERT INTO `kindergarten_info` VALUES ('40', 'Minnie', 'Disney', '1', '0', '', '2024-01-19');
INSERT INTO `kindergarten_info` VALUES ('41', 'Donald', 'Disney', '1', '0', '', '2024-01-19');
INSERT INTO `kindergarten_info` VALUES ('42', 'Mickey', 'Disney', '1', '0', '', '2024-01-21');
INSERT INTO `kindergarten_info` VALUES ('43', 'Minnie', 'Disney', '1', '0', '', '2024-01-21');
INSERT INTO `kindergarten_info` VALUES ('44', 'Donald', 'Disney', '1', '0', '', '2024-01-21');
INSERT INTO `kindergarten_info` VALUES ('45', 'Mickey', 'Disney', '1', '0', '', '2024-02-02');
INSERT INTO `kindergarten_info` VALUES ('46', 'Minnie', 'Disney', '1', '0', '', '2024-02-02');
INSERT INTO `kindergarten_info` VALUES ('47', 'Donald', 'Disney', '1', '0', '', '2024-02-02');
INSERT INTO `kindergarten_info` VALUES ('48', 'Mickey', 'Disney', '0', '1', '', '2026-12-03');
INSERT INTO `kindergarten_info` VALUES ('49', 'Minnie', 'Disney', '1', '0', '', '2026-12-03');
INSERT INTO `kindergarten_info` VALUES ('50', 'Donald', 'Disney', '1', '0', '', '2026-12-03');
INSERT INTO `kindergarten_info` VALUES ('51', 'Mickey', 'Disney', '0', '0', '', '2026-12-13');
INSERT INTO `kindergarten_info` VALUES ('52', 'Minnie', 'Disney', '0', '0', '', '2026-12-13');
INSERT INTO `kindergarten_info` VALUES ('53', 'Donald', 'Disney', '0', '1', '', '2026-12-13');
INSERT INTO `kindergarten_info` VALUES ('54', 'Elmo', 'Disney', '0', '0', '', '2026-12-13');
INSERT INTO `kindergarten_info` VALUES ('55', 'Mickey', 'Disney', '1', '0', '', '2026-12-18');
INSERT INTO `kindergarten_info` VALUES ('56', 'Minnie', 'Disney', '1', '0', '', '2026-12-18');
INSERT INTO `kindergarten_info` VALUES ('57', 'Donald', 'Disney', '1', '0', '', '2026-12-18');
INSERT INTO `kindergarten_info` VALUES ('58', 'Elmo', 'Disney', '1', '0', '', '2026-12-18');
INSERT INTO `kindergarten_info` VALUES ('59', 'Abby', 'SS', '1', '0', '', '2026-12-21');

-- ----------------------------
-- Table structure for `kindergarten_rec`
-- ----------------------------
DROP TABLE IF EXISTS `kindergarten_rec`;
CREATE TABLE `kindergarten_rec` (
  `sn` int(11) NOT NULL AUTO_INCREMENT,
  `account` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `classroom` varchar(30) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `nap` tinyint(1) DEFAULT 1,
  `poop` tinyint(1) DEFAULT 0,
  `note` varchar(1000) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT '',
  `date` date DEFAULT NULL,
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of kindergarten_rec
-- ----------------------------
