-- Creating table for Grade Levels
CREATE TABLE grade_levels (
                              grade_id INT PRIMARY KEY AUTO_INCREMENT,
                              grade_name VARCHAR(50) NOT NULL,
                              age_range VARCHAR(50) NOT NULL
);

-- Creating table for Subjects
CREATE TABLE subjects (
                          subject_id INT PRIMARY KEY AUTO_INCREMENT,
                          subject_name VARCHAR(100) NOT NULL
);

-- Creating table for Language Learning Varieties
CREATE TABLE language_varieties (
                                    variety_id INT PRIMARY KEY AUTO_INCREMENT,
                                    variety_name VARCHAR(100) NOT NULL
);

-- Creating table for Platforms
CREATE TABLE platforms (
                           platform_id INT PRIMARY KEY AUTO_INCREMENT,
                           platform_name VARCHAR(100) NOT NULL
);

-- Creating table for Methodologies
CREATE TABLE methodologies (
                               methodology_id INT PRIMARY KEY AUTO_INCREMENT,
                               methodology_name VARCHAR(255) NOT NULL
);

-- Creating the main table to link customers to their classes
CREATE TABLE customer_classes (
                                  id INT PRIMARY KEY AUTO_INCREMENT,
                                  customer_id INT NOT NULL,
                                  grade_id INT,
                                  subject_id INT,
                                  variety_id INT,
                                  platform_id INT,
                                  methodology_id INT
);

-- Inserting data for Grade Levels
INSERT INTO grade_levels (grade_name, age_range) VALUES
                                                     ('-- Select --', '-- Select -'),
                                                     ('Kindergarten', 'Ages 5-6'),
                                                     ('Grade 1', 'Ages 6-7'),
                                                     ('Grade 2', 'Ages 7-8'),
                                                     ('Grade 3', 'Ages 8-9'),
                                                     ('Grade 4', 'Ages 9-10'),
                                                     ('Grade 5', 'Ages 10-11'),
                                                     ('Grade 6', 'Ages 11-12'),
                                                     ('Grade 7', 'Ages 12-13'),
                                                     ('Grade 8', 'Ages 13-14'),
                                                     ('Grade 9', 'Ages 14-15'),
                                                     ('Grade 10', 'Ages 15-16'),
                                                     ('Grade 11', 'Ages 16-17'),
                                                     ('Grade 12', 'Ages 17-18');

-- Inserting data for Subjects
INSERT INTO subjects (subject_name) VALUES
                                        ('-- Select --'),
                                        ('Mathematics'),
                                        ('English Language Arts (ELA) or Language Arts'),
                                        ('Science'),
                                        ('Social Studies'),
                                        ('History'),
                                        ('Geography'),
                                        ('Physical Education (PE)'),
                                        ('Health Education'),
                                        ('Foreign Languages'),
                                        ('Fine Arts'),
                                        ('Computer Science and Technology'),
                                        ('Career and Technical Education (CTE)'),
                                        ('Civics or Government'),
                                        ('Economics'),
                                        ('Environmental Education'),
                                        ('Literature'),
                                        ('Writing and Composition'),
                                        ('Physical Sciences'),
                                        ('Biology'),
                                        ('Earth and Space Sciences'),
                                        ('Environmental Science'),
                                        ('Psychology'),
                                        ('Sociology'),
                                        ('Advanced Placement (AP) Courses'),
                                        ('Special Education'),
                                        ('Gifted and Talented Education (GATE)'),
                                        ('Spanish (foreign language instruction)'),
                                        ('French (foreign language instruction)'),
                                        ('Portuguese (foreign language instruction)'),
                                        ('German (foreign language instruction)');

-- Inserting data for Language Learning Varieties
INSERT INTO language_varieties (variety_name) VALUES
                                                  ('-- Select --'),
                                                  ('ESL - English as a Second Language'),
                                                  ('EFL - English as a Foreign Language'),
                                                  ('ESOL - English for Speakers of Other Languages'),
                                                  ('TESOL - Teaching English to Speakers of Other Languages'),
                                                  ('TEFL - Teaching English as a Foreign Language'),
                                                  ('TESL - Teaching English as a Second Language');

-- Inserting data for Platforms
INSERT INTO platforms (platform_name) VALUES
                                          ('-- Select --'),
                                          ('Summit Learning'),
                                          ('The Modern School (TMS)'),
                                          ('New Tech Network'),
                                          ('Big Picture Learning'),
                                          ('Expeditionary Learning (EL Education)'),
                                          ('Montessori Schools'),
                                          ('Waldorf Education'),
                                          ('International Baccalaureate (IB)'),
                                          ('Blended Learning'),
                                          ('Competency-Based Education (CBE)'),
                                          ('High-Tech High');

-- Inserting data for Methodologies
INSERT INTO methodologies (methodology_name) VALUES
                                                 ('-- Select --'),
                                                 ('Traditional Teaching'),
                                                 ('Project-Based Learning (PBL)'),
                                                 ('Collaborative Learning'),
                                                 ('Inquiry-Based Learning'),
                                                 ('Flipped Classroom'),
                                                 ('Experiential Learning'),
                                                 ('Differentiated Instruction'),
                                                 ('Cooperative Learning'),
                                                 ('Socratic Method'),
                                                 ('Direct Instruction'),
                                                 ('Problem-Based Learning (PBL)'),
                                                 ('Montessori Method'),
                                                 ('Reggio Emilia Approach'),
                                                 ('Place-Based Education'),
                                                 ('Critical Pedagogy'),
                                                 ('Universal Design for Learning (UDL)'),
                                                 ('Fluency-Based Instruction'),
                                                 ('Integrated Curriculum'),
                                                 ('Student-Centered Learning'),
                                                 ('Whole Brain Teaching');
