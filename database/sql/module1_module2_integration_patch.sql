-- Run this only after importing the user's ktm_edois SQL dump.
USE ktm_edois;

-- Stop the vendor expiry/inactive date from changing whenever the supplier row is updated.
ALTER TABLE supplier
    MODIFY inactiveDate TIMESTAMP NULL DEFAULT NULL;

-- A delivery order is submitted by a vendor before a KTMB officer is assigned.
ALTER TABLE deliveryorder
    MODIFY userID INT(11) NULL;

-- Notifications can be generated automatically, so an officer sender is optional.
ALTER TABLE notification
    MODIFY userID INT(11) NULL;

-- Module 1 API transaction log.
CREATE TABLE IF NOT EXISTS apilog (
    logID INT(11) NOT NULL AUTO_INCREMENT,
    supplierID INT(10) NULL,
    apiAction VARCHAR(255) NOT NULL,
    apiStatus VARCHAR(50) NOT NULL,
    errorMessage TEXT NULL,
    apiDetails TEXT NULL,
    `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (logID),
    KEY apilog_supplierID_index (supplierID),
    CONSTRAINT apilog_supplier_fk
        FOREIGN KEY (supplierID) REFERENCES supplier(supplierID)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
