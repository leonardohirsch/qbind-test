TRUNCATE TABLE vat_numbers;

INSERT INTO vat_numbers
  (input_value, final_value, status, corrections, error_code, source, created_at)
VALUES
  ('it12345678901', 'IT12345678901', 'valid', JSON_ARRAY('uppercased'), NULL, 'csv', NOW());

INSERT INTO vat_numbers
  (input_value, final_value, status, corrections, error_code, source, created_at)
VALUES
  ('98765432158', 'IT98765432158', 'corrected', JSON_ARRAY('added_prefix_it'), NULL, 'csv', NOW());

INSERT INTO vat_numbers
  (input_value, final_value, status, corrections, error_code, source, created_at)
VALUES
  ('IT12345', NULL, 'invalid', NULL, 'must_have_11_digits', 'csv', NOW());

INSERT INTO vat_numbers
  (input_value, final_value, status, corrections, error_code, source, created_at)
VALUES
  ('123-hello', NULL, 'invalid', NULL, 'non_digit_chars', 'csv', NOW());

INSERT INTO vat_numbers
  (input_value, final_value, status, corrections, error_code, source, created_at)
VALUES
  ('', NULL, 'invalid', NULL, 'empty_input', 'csv', NOW());

