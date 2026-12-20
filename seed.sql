-- 5 users
INSERT INTO users (firstname, lastname, email, role, created_at, password)
VALUES
    ('Amara', 'Reid', 'amara.reid@example.com', 'Member', '2026-10-01 09:00:00', '$2y$10$uq7IUH3PVvK0RI/hWl8moOLebsMHc5JFFFK7gvxXle2LyurglOBXC'),
    ('Devon', 'Campbell', 'devon.campbell@example.com', 'Member', '2026-10-02 09:00:00', '$2y$10$qMaIZ4M7SrCe8H8gbmOdEeaAjogczetA/hkpBw8bV/RBi3nCd9stW'),
    ('Keisha', 'Morgan', 'keisha.morgan@example.com', 'Member', '2026-10-03 09:00:00', '$2y$10$o0HnlfAPWJyNrUbUkS5Nt.tVQQCLQREOxITbUyo.oyyyTfv8ckhp6'),
    ('Omar', 'Grant', 'omar.grant@example.com', 'Member', '2026-10-04 09:00:00', '$2y$10$V5bBMkITw3qNSTCAdQc1l.d0oms9FNsgRJLkxVlsoKBGo4bTt2L/q'),
    ('Talia', 'Clarke', 'talia.clarke@example.com', 'Member', '2026-10-05 09:00:00', '$2y$10$eqFhKWvmNS1psyvpVXeU8.jiwL/PTaEkC7LvDY2T42CKsuP/bA3Qy');

-- 10 contacts
INSERT INTO contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
VALUES
    ('Ms', 'Nadine', 'Blake', 'nadine.blake@example.com', '876-555-0101', 'Blue Cove Catering', 'Sales Lead', 2, 3, '2026-11-03 09:15:00', '2026-11-10 11:00:00'),
    ('Mr', 'Andre', 'Bennett', 'andre.bennett@example.com', '876-555-0102', 'Parish Print Studio', 'Support', 3, 4, '2026-11-06 08:40:00', '2026-11-06 14:25:00'),
    ('Dr', 'Imani', 'Foster', 'imani.foster@example.com', '876-555-0103', 'Hillside Dental Care', 'Sales Lead', 4, 1, '2026-11-11 13:00:00', '2026-11-12 10:00:00'),
    ('Mrs', 'Simone', 'Walters', 'simone.walters@example.com', '876-555-0104', 'Fern Valley Books', 'Support', 5, 6, '2026-11-13 10:05:00', '2026-11-14 12:40:00'),
    ('Prof', 'Julian', 'Ellis', 'julian.ellis@example.com', '876-555-0105', 'Coral Ridge Institute', 'Sales Lead', 6, 2, '2026-11-17 08:45:00', '2026-11-20 14:00:00'),
    ('Miss', 'Rochelle', 'Davis', 'rochelle.davis@example.com', '876-555-0106', 'Kingston Cycle Works', 'Support', 1, 5, '2026-11-21 12:30:00', '2026-11-21 13:45:00'),
    ('Mr', 'Dwayne', 'O''Neil', 'dwayne.oneil@example.com', '876-555-0107', 'O''Neil Marine Supplies', 'Sales Lead', 3, 6, '2026-11-23 09:10:00', '2026-12-02 10:30:00'),
    ('Ms', 'Alicia', 'Brown', 'alicia.brown@example.com', '876-555-0108', 'Orchid Lane Pharmacy', 'Support', 2, 4, '2026-12-02 14:15:00', '2026-12-03 09:05:00'),
    ('Mrs', 'Janelle', 'Thomas', 'janelle.thomas@example.com', '876-555-0109', 'Harbour View Events', 'Sales Lead', 5, 1, '2026-12-07 10:00:00', '2026-12-07 11:20:00'),
    ('Dr', 'Malik', 'Campbell', 'malik.campbell@example.com', '876-555-0110', 'Lighthouse Animal Clinic', 'Support', 4, 3, '2026-12-11 08:30:00', '2026-12-14 09:30:00');

-- 20 notes
INSERT INTO notes (contact_id, created_by, created_at, comment)
VALUES
    (1, 2, '2026-11-03 10:20:00',
     'Nadine is comparing ordering systems for two catering teams. She wants both teams to share a calendar without seeing each other''s invoices.'),
    (1, 3, '2026-11-05 13:30:00',
     'Sent a quote for six users and a sample kitchen schedule.'),
    (1, 2, '2026-11-10 11:00:00',
     'Nadine approved the trial. The first event is a breakfast for eighty guests. She will send the menu on Tuesday. I will call the kitchen supervisor before the trial starts.'),
    (2, 3, '2026-11-06 09:12:00',
     'The receipt printer stops after the first copy. Andre confirmed that the problem started after the workstation was replaced.'),
    (2, 4, '2026-11-06 14:25:00',
     'The new workstation was using a generic printer driver. Installed the correct driver and printed three test receipts. Andre confirmed that both copies now print.'),
    (3, 4, '2026-11-12 10:00:00',
     'Imani requested a demonstration of appointment reminders. Her reception team is available after lunch on Thursdays. Please include the option to reschedule by text.'),
    (4, 5, '2026-11-13 10:20:00',
     'Simone reported that several books appear twice in the stock report.'),
    (4, 6, '2026-11-14 12:40:00',
     'We traced the duplicate entries to a second upload of the same stock file. Simone will review the affected titles before we make any adjustments.'),
    (5, 6, '2026-11-17 09:30:00',
     'Julian needs temporary access for visiting lecturers. The institute expects twelve visitors in January.'),
    (5, 2, '2026-11-20 14:00:00',
     'Sent two pricing options. One covers a single term. The other covers the academic year. Julian will discuss both at the next department meeting.'),
    (6, 1, '2026-11-21 13:45:00',
     'Rochelle could not find a repair order after a customer changed the pickup date. We found it under the new date and saved a search for open orders.'),
    (7, 3, '2026-11-23 11:15:00',
     'Dwayne wants to track deliveries to three marinas from a single screen.'),
    (7, 6, '2026-11-25 15:10:00',
     'The dispatch team joined the demonstration. They need a way to mark a delivery as partially received. I sent a short example using a split shipment.'),
    (7, 3, '2026-12-02 10:30:00',
     'Dwayne''s team selected the monthly plan. He requested a revised quote showing the additional driver accounts.'),
    (8, 2, '2026-12-02 15:20:00',
     'The weekly inventory email did not arrive. Alicia checked the shared inbox and the junk folder.'),
    (8, 4, '2026-12-03 09:05:00',
     'The report was going to an old address. Alicia confirmed the new address. I updated the recipient list and sent a test report. She confirmed receipt while we were on the call.'),
    (9, 5, '2026-12-07 11:20:00',
     'Janelle requested a written estimate for the summer concert series. Please include weekend support and a separate price for on-site training.'),
    (10, 4, '2026-12-11 08:52:00',
     'Malik reported that the appointment calendar opens on the wrong day.'),
    (10, 3, '2026-12-11 10:15:00',
     'The clinic computer had the wrong time zone. Malik corrected it and signed back in. The calendar now opens on the current day.'),
    (10, 4, '2026-12-14 09:30:00',
     'Malik confirmed that the calendar stayed correct over the weekend. The clinic agreed to close the ticket.');
