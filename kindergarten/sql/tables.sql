/*
Navicat MySQL Data Transfer

Source Server         : youchen
Source Server Version : 50562
Source Host           : 123.59.232.205:3306
Source Database       : a0306143220

Target Server Type    : MYSQL
Target Server Version : 50562
File Encoding         : 65001

Date: 2024-02-04 11:18:54
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `kindergarten_account`
-- ----------------------------
DROP TABLE IF EXISTS `kindergarten_account`;
CREATE TABLE `kindergarten_account` (
  `sn` int(5) NOT NULL AUTO_INCREMENT,
  `account` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `password` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `privilege` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `classroom` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `status` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of kindergarten_account
-- ----------------------------
INSERT INTO `kindergarten_account` VALUES ('1', 'admin', '0', 'admin', '', '1');
INSERT INTO `kindergarten_account` VALUES ('4', 'Disney', '0', 'classroom', '', '1');
INSERT INTO `kindergarten_account` VALUES ('5', 'Mickey', '0', 'kid', 'Disney', '1');
INSERT INTO `kindergarten_account` VALUES ('9', 'SS', '0', 'classroom', '', '1');
INSERT INTO `kindergarten_account` VALUES ('10', 'Minnie', '0', 'kid', 'Disney', '1');
INSERT INTO `kindergarten_account` VALUES ('11', 'Donald', '0', 'kid', 'Disney', '1');
INSERT INTO `kindergarten_account` VALUES ('12', 'Elmo', '0', 'kid', 'SS', '1');
INSERT INTO `kindergarten_account` VALUES ('13', 'Abby', '0', 'kid', 'SS', '1');

-- ----------------------------
-- Table structure for `kindergarten_info`
-- ----------------------------
DROP TABLE IF EXISTS `kindergarten_info`;
CREATE TABLE `kindergarten_info` (
  `sn` int(11) NOT NULL AUTO_INCREMENT,
  `account` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `classroom` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `nap` tinyint(1) DEFAULT '1',
  `poop` tinyint(1) DEFAULT '0',
  `note` varchar(1000) CHARACTER SET utf8 DEFAULT '',
  `date` date DEFAULT NULL,
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=latin1;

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

-- ----------------------------
-- Table structure for `kindergarten_rec`
-- ----------------------------
DROP TABLE IF EXISTS `kindergarten_rec`;
CREATE TABLE `kindergarten_rec` (
  `sn` int(11) NOT NULL AUTO_INCREMENT,
  `account` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `classroom` varchar(30) CHARACTER SET utf8 DEFAULT '',
  `nap` tinyint(1) DEFAULT '1',
  `poop` tinyint(1) DEFAULT '0',
  `note` varchar(1000) CHARACTER SET utf8 DEFAULT '',
  `date` date DEFAULT NULL,
  PRIMARY KEY (`sn`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of kindergarten_rec
-- ----------------------------
