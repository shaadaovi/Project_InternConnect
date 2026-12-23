ALTER TABLE `faculty`
  ADD `full_name` varchar(150) NOT NULL DEFAULT '' AFTER `user_id`,
  ADD `employee_id` varchar(50) DEFAULT NULL UNIQUE AFTER `full_name`,
  ADD `contact_number` varchar(25) DEFAULT NULL AFTER `employee_id`;
