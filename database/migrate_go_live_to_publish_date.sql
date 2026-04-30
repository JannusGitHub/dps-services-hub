-- Rename go_live_date column to publish_date
ALTER TABLE cards CHANGE COLUMN go_live_date publish_date DATETIME NULL;
