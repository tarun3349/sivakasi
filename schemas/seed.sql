-- Default admin user and basic categories
INSERT INTO users (email, mobile, password_hash, role, name) VALUES
  (DEFAULT_ADMIN_EMAIL, '9999999999', PASSWORD(DEFAULT_ADMIN_PASSWORD), 'admin', 'KTS Admin');
