CREATE TABLE posts (
    id             INTEGER PRIMARY KEY AUTOINCREMENT,
    destination_id INTEGER NOT NULL REFERENCES destinations(id),
    title          TEXT NOT NULL,
    content        TEXT NOT NULL,
    status         TEXT NOT NULL DEFAULT 'draft'
                   CHECK (status IN ('draft', 'planned', 'published')),
    planned_date   TEXT,
    created_at     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at     TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO posts (destination_id, title, content, status, planned_date)
VALUES (1, 'Weekend sa Carmen', 'Sample content lang ito.', 'planned', '2027-01-15');