create database if not exists Genc_demo;

use Genc_demo;

-- Create a table to store the data
-- $First_name = $_POST['First_name'];
-- $Last_name = $_POST['Last_name'];
-- $email = $_POST['email'];
-- $phone_number = $_POST['phone_number'];
-- $Gender = $_POST['Gender'];
-- $Course = $_POST['Course'];

create table if not exists Genc_demo (
    id int auto_increment primary key,
    First_name varchar(50) not null,
    Last_name varchar(50) not null,
    email varchar(100) not null,
    phone_number varchar(15) not null,
    Gender varchar(10) not null,
    Course varchar(50) not null);

-- Insert the data into the table
insert into Genc_demo (First_name, Last_name, email, phone_number,Gender, Course)
values ('John', 'Doe', 'abc@example', '123456789', 'male', 'Computer Science'),('Jane', 'Smith', 'xyz@example', '987654321 ,'male', 'Mathematics');

-- Select the data from the table
select * from Genc_demo;
