CREATE TABLE IF NOT EXISTS `file_manager` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `doc_name` varchar(255) NOT NULL,
    `file_name` varchar(100) NOT NULL,
    `file_path` varchar(255) NOT NULL,
    `file_size` int(11) NOT NULL DEFAULT 0,
    `file_type` varchar(100) NOT NULL DEFAULT '',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `file_manager` (`doc_name`, `file_name`, `file_path`, `file_size`, `file_type`) VALUES
('Welcome Letter', 'welcome_ax7f2b.pdf', '../modules/file_manager/files/welcome_ax7f2b.pdf', 12453, 'application/pdf'),
('Annual Report', 'report_2025_k3m9n1.pdf', '../modules/file_manager/files/report_2025_k3m9n1.pdf', 89201, 'application/pdf'),
('Style Guide', 'styleguide_d4p8q2.pdf', '../modules/file_manager/files/styleguide_d4p8q2.pdf', 245600, 'application/pdf'),
('Project Proposal', 'proposal_r2c5v7.pdf', '../modules/file_manager/files/proposal_r2c5v7.pdf', 189342, 'application/pdf'),
('Release Notes', 'notes_v2_h6j1l8.txt', '../modules/file_manager/files/notes_v2_h6j1l8.txt', 4580, 'text/plain'),
('Budget Spreadsheet', 'budget_x3y9z1.csv', '../modules/file_manager/files/budget_x3y9z1.csv', 15670, 'text/csv'),
('Meeting Minutes', 'minutes_j4k2w5.pdf', '../modules/file_manager/files/minutes_j4k2w5.pdf', 34210, 'application/pdf');
