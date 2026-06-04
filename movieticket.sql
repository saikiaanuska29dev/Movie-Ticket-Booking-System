/*
Navicat MySQL Data Transfer

Source Server         : con
Source Server Version : 50505
Source Host           : localhost:3306
Source Database       : movietick

Target Server Type    : MYSQL
Target Server Version : 50505
File Encoding         : 65001

Date: 2025-06-04 20:49:01
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for `booking`
-- ----------------------------
DROP TABLE IF EXISTS `booking`;
CREATE TABLE `booking` (
  `bookid` int(11) NOT NULL AUTO_INCREMENT,
  `sid` int(11) NOT NULL,
  `date` date NOT NULL,
  `cat` varchar(20) NOT NULL,
  `nop` int(11) NOT NULL,
  `seats` varchar(20) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `payment` varchar(10) NOT NULL,
  PRIMARY KEY (`bookid`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of booking
-- ----------------------------
INSERT INTO `booking` VALUES ('15', '10', '2025-06-02', 'Club', '2', '1,2', '91', 'No');
INSERT INTO `booking` VALUES ('16', '8', '2025-06-05', 'Club', '1', '10', '91', 'No');
INSERT INTO `booking` VALUES ('17', '11', '2025-06-05', 'Club', '1', '8', '91', 'No');
INSERT INTO `booking` VALUES ('18', '16', '2025-06-05', 'Gold', '2', '5,4', '91', 'No');

-- ----------------------------
-- Table structure for `login`
-- ----------------------------
DROP TABLE IF EXISTS `login`;
CREATE TABLE `login` (
  `username` varchar(10) NOT NULL,
  `password` varchar(10) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of login
-- ----------------------------
INSERT INTO `login` VALUES ('a', '1');

-- ----------------------------
-- Table structure for `movies`
-- ----------------------------
DROP TABLE IF EXISTS `movies`;
CREATE TABLE `movies` (
  `mid` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `genre` varchar(20) NOT NULL,
  `language` varchar(10) NOT NULL,
  `cast` varchar(100) NOT NULL,
  `length` varchar(10) NOT NULL,
  `about` varchar(200) NOT NULL,
  `poster` varchar(50) NOT NULL,
  PRIMARY KEY (`mid`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of movies
-- ----------------------------
INSERT INTO `movies` VALUES ('8', 'Sikandar', 'Action', 'Hindi', 'Salman khan , Rashmika mandanna', '2h 30m', 'Sikandar follows the journey of a man who overcomes all hurdles that life throws his way just so that he can alleviate the plight of the less fortunate and those in need of his help. His transition fr', 'Movies/67ea68245222f.avif');
INSERT INTO `movies` VALUES ('12', 'Bhool Chuk Maaf', 'Drama', 'Hindi', ' Rajkummar Rao,Wamiqa Gabbi,Sanjay Mishra', '2h 1min', 'Titli hai Ranjan ka pyaar, par haldi par atka hai uska sansaar,\r\nToh dekhne zaroor aaiyega inki kahaani with parivaar.', 'Movies/68405903624c8.avif');
INSERT INTO `movies` VALUES ('13', 'final destination: bloodlines', 'Suspense Thriller', 'English', 'Kaitlyn Santa Juana,Richard Harmon,Brec Bassinger', '1h 50min', 'Death doesn`t take no for an answer. Death is coming. and the one person who might be able to break the cycle of death and save her family from the grisly demise that inevitably awaits them all.', 'Movies/68405af23370f.avif');
INSERT INTO `movies` VALUES ('15', 'Bhaimon Da', 'Drama', 'Assamese', 'Bondip Sarma , Yasashree Bhuyan', '2h 39min', 'Bhaimon Da is a heartfelt cinematic tribute, marking the first-ever commercial biopic on the legendary Assamese filmmaker, Munin Barua.\r\n', 'Movies/68405d0162400.avif');

-- ----------------------------
-- Table structure for `otp`
-- ----------------------------
DROP TABLE IF EXISTS `otp`;
CREATE TABLE `otp` (
  `mobile` bigint(20) NOT NULL,
  `password` int(11) NOT NULL,
  PRIMARY KEY (`mobile`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of otp
-- ----------------------------

-- ----------------------------
-- Table structure for `schedule`
-- ----------------------------
DROP TABLE IF EXISTS `schedule`;
CREATE TABLE `schedule` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mid` int(11) NOT NULL,
  `screen` varchar(10) NOT NULL,
  `timing` varchar(20) NOT NULL,
  `rate1` int(11) NOT NULL,
  `rate2` int(11) NOT NULL,
  `rate3` int(11) NOT NULL,
  `rate4` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of schedule
-- ----------------------------
INSERT INTO `schedule` VALUES ('8', '8', '1', '20:37', '200', '240', '320', '420');
INSERT INTO `schedule` VALUES ('12', '12', '2', '01:22', '200', '240', '320', '420');
INSERT INTO `schedule` VALUES ('13', '13', '1', '02:15', '200', '240', '320', '420');
INSERT INTO `schedule` VALUES ('16', '15', '2', '13:20', '200', '240', '320', '500');

-- ----------------------------
-- Table structure for `screens`
-- ----------------------------
DROP TABLE IF EXISTS `screens`;
CREATE TABLE `screens` (
  `sno` varchar(10) NOT NULL,
  `seat1` int(11) NOT NULL,
  `seat2` int(11) NOT NULL,
  `seat3` int(11) NOT NULL,
  `seat4` int(11) NOT NULL,
  PRIMARY KEY (`sno`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ----------------------------
-- Records of screens
-- ----------------------------
INSERT INTO `screens` VALUES ('1', '20', '50', '20', '15');
INSERT INTO `screens` VALUES ('2', '20', '50', '20', '15');
INSERT INTO `screens` VALUES ('3', '20', '50', '20', '15');
