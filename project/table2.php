CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    dob DATE NOT NULL,
    business_experience TEXT,
    reasons_for_dealership TEXT NOT NULL,
    marketing_plan TEXT NOT NULL,
    bankruptcy VARCHAR(3) NOT NULL,
    felony VARCHAR(3) NOT NULL,
    hearing_about_opportunity VARCHAR(255),
    reference_name VARCHAR(50),
    reference_company VARCHAR(100),
    reference_contact VARCHAR(20),
    why_dealership TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




-- Create a table to store the current count
CREATE TABLE id_sequence (
    sequence_name VARCHAR(50) PRIMARY KEY,
    current_value INT
);

-- Initialize the sequence with a starting value
INSERT INTO id_sequence (sequence_name, current_value) VALUES ('dof_sequence', 0);

-- Create the main table to store form data
CREATE TABLE dairy_dealership (
    id VARCHAR(10) PRIMARY KEY,
    firstName VARCHAR(255) NOT NULL,
    lastName VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    dob DATE NOT NULL,
    businessExperience TEXT,
    reasonsForDealership TEXT NOT NULL,
    marketingPlan TEXT NOT NULL,
    locationOfShop VARCHAR(255) NOT NULL,
    photo VARCHAR(255),
    signature VARCHAR(255),
    ownerName VARCHAR(255) NOT NULL,
    shopName VARCHAR(255) NOT NULL,
    contactInformation VARCHAR(255) NOT NULL,
    professionalReferenceLocation VARCHAR(255) NOT NULL,
    bankruptcy ENUM('Yes', 'No') NOT NULL,
    felony ENUM('Yes', 'No') NOT NULL,
    hearingAboutOpportunity VARCHAR(255),
    whyDealership TEXT NOT NULL,
    submissionDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create a trigger to generate the 'id' value before inserting into the main table
DELIMITER //
CREATE TRIGGER before_insert_dairy_dealership
BEFORE INSERT ON dairy_dealership
FOR EACH ROW
BEGIN
    DECLARE next_id INT;

    -- Increment the current value and use it for the new ID
    UPDATE id_sequence
    SET current_value = current_value + 1
    WHERE sequence_name = 'dof_sequence';

    SELECT CONCAT('DOF', LPAD(current_value, 3, '0')) INTO next_id;

    SET NEW.id = next_id;
END;
//
DELIMITER ;
