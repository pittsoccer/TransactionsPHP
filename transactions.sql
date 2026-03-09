-- NOTE: this will cause the script to fail if there is no such database
-- uncomment when you are ready to rebuild your database 
DROP DATABASE transactions;

CREATE DATABASE transactions;

USE transactions;

CREATE TABLE payments (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100),
	balance FLOAT
);

INSERT INTO payments(name,balance)
VALUES("Joe Blow",1000),("Jane Doe", 300);
