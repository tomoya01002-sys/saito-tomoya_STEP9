INSERT INTO companies (company_name, created_at, updated_at) VALUES ('TNG', NOW(), NOW());
UPDATE users SET company_id = 1 WHERE id = 1;
