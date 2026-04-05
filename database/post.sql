-- Create the User table
drop table if exists User;

CREATE TABLE IF NOT EXISTS User (
    UserID INTEGER PRIMARY KEY,
    Username VARCHAR(20) NOT NULL UNIQUE
);

-- Create the Post table
drop table if exists Post;

CREATE TABLE IF NOT EXISTS Post (
    PostID INTEGER PRIMARY KEY,
    Title VARCHAR(20) NOT NULL,
    Message TEXT NOT NULL,
    Date DATETIME DEFAULT CURRENT_TIMESTAMP,
    Likes INTEGER DEFAULT 0,
    Author VARCHAR(20) NOT NULL REFERENCES User(Username)
    
);

-- Create the Comment table
-- drop table if exists Comment;

CREATE TABLE IF NOT EXISTS Comment (
    CommentID INTEGER PRIMARY KEY AUTOINCREMENT,
    Message TEXT NOT NULL,
    Date DATETIME DEFAULT CURRENT_TIMESTAMP,
    PostID INTEGER NOT NULL REFERENCES Post(PostID),
    UserID INTEGER NOT NULL REFERENCES User(UserID),
    ParentCommentID INTEGER REFERENCES Comment(CommentID) 
);

-- Insert sample data into the User table
INSERT INTO User (Username)
VALUES
    ('userA'),
    ('userB'),
    ('userC');

-- Insert sample data into the Post table
INSERT INTO Post (Title, Author, Message, Likes)
VALUES
    ('First', 'userA', 'jesus', 0),
    ('ANY', 'userB', 'strong', 50),
    ('Programming', 'userA', 'language.', 0);

-- Insert sample data into the Comment table
INSERT INTO Comment (Message, PostID, UserID)
VALUES
    ('Nice post!', 1, 2),
    ('I agree with you.', 1, 3),
    ('random', 2, 1),
    ('very noice', 3, 2),
    ('hahahahaha', 3, 3);