DROP TABLE IF EXISTS invoices;

CREATE TABLE invoices (
  invoice_number TEXT PRIMARY KEY,
  client_name TEXT NOT NULL,
  client_email TEXT NOT NULL,
  invoice_amount INTEGER NOT NULL,
  invoice_status TEXT NOT NULL CHECK (invoice_status IN ('draft', 'pending', 'paid')),
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO invoices (invoice_number, client_name, client_email, invoice_amount, invoice_status) VALUES
('BIRHN', 'Acme Design Studio', 'billing@acmedesign.example', 1200, 'draft'),
('PLQAZ', 'Northwind Traders', 'accounts@northwind.example', 2450, 'pending'),
('ZXCVB', 'Blue River Books', 'finance@blueriver.example', 875, 'paid'),
('MNOPQ', 'Greenfield Farms', 'office@greenfield.example', 3200, 'pending'),
('RSTUV', 'Metro Events Co.', 'invoices@metroevents.example', 640, 'draft'),
('WXYZA', 'Summit Learning', 'admin@summitlearning.example', 1890, 'paid');

