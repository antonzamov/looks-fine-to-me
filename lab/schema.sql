CREATE TABLE customers (
    id            INTEGER PRIMARY KEY,
    name          TEXT NOT NULL,
    email         TEXT NOT NULL UNIQUE,
    phone         TEXT NOT NULL DEFAULT '',
    role          TEXT NOT NULL DEFAULT 'customer',
    password_hash TEXT NOT NULL
);

CREATE TABLE products (
    id       INTEGER PRIMARY KEY,
    name     TEXT NOT NULL,
    category TEXT NOT NULL,
    price    INTEGER NOT NULL -- in cents, like all amounts here
);
INSERT INTO products VALUES
    (1, 'Trail bike',   'bikes', 89900),
    (2, 'City bike',    'bikes', 54900),
    (3, 'Cargo bike',   'bikes', 249900),
    (4, 'Helmet',       'gear',  5900),
    (5, 'Chain lock',   'gear',  3900);

CREATE TABLE invoices (
    id          INTEGER PRIMARY KEY,
    customer_id INTEGER NOT NULL,
    total       INTEGER NOT NULL,
    address     TEXT NOT NULL
);
INSERT INTO invoices VALUES
    (1041, 1, 249900, 'Anna Berg, 3 Mill Road'),
    (1042, 2, 5900,   'Ben Stone, 18 Station Street');

CREATE TABLE orders (
    id          INTEGER PRIMARY KEY,
    customer_id INTEGER NOT NULL,
    status      TEXT NOT NULL,
    total       INTEGER NOT NULL,
    address     TEXT NOT NULL
);
INSERT INTO orders VALUES
    (501, 1, 'shipped', 249900, '3 Mill Road'),
    (502, 2, 'open',    5900,   '18 Station Street');

CREATE TABLE gift_cards (code TEXT PRIMARY KEY, balance INTEGER NOT NULL);
INSERT INTO gift_cards VALUES ('GIFT-50', 5000);

CREATE TABLE password_resets (customer_id INTEGER NOT NULL, token_hash TEXT NOT NULL, expires_at INTEGER NOT NULL);
CREATE TABLE login_attempts (address TEXT NOT NULL, email TEXT NOT NULL, attempted_at INTEGER NOT NULL);
CREATE TABLE mails (recipient TEXT NOT NULL, subject TEXT NOT NULL, body TEXT NOT NULL);
