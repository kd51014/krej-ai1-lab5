CREATE TABLE IF NOT EXISTS post (
                                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                                    subject TEXT NOT NULL,
                                    content TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS category (
                                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                                        name TEXT NOT NULL,
                                        description TEXT
);