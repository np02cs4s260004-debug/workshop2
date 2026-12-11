

INSERT INTO Courses (CourseName, Description) VALUES
('HTML and CSS', 'Learn website design'),
('JavaScript', 'Learn programming'),
('PHP and MySQL', 'Backend development');

INSERT INTO Resources (Title, ResourceType, ResourceLink, CourseID) VALUES
('HTML Basics', 'PDF', 'html.pdf', 1),
('CSS Tutorial', 'Video', 'css.mp4', 1),
('JavaScript Introduction', 'PDF', 'js.pdf', 2),
('JavaScript Functions', 'Video', 'functions.mp4', 2),
('PHP Guide', 'PDF', 'php.pdf', 3);


SELECT * FROM Courses;
SELECT * FROM Resources;


SELECT Resources.Title, Courses.CourseName
FROM Resources
INNER JOIN Courses
ON Resources.CourseID = Courses.CourseID;


SELECT Courses.CourseName, Resources.Title
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID;


CREATE VIEW course_resources AS
SELECT Courses.CourseName, Resources.Title,
Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;

SELECT * FROM course_resources;


SELECT Courses.CourseName,
COUNT(Resources.ResourceID) AS TotalResources
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID
GROUP BY Courses.CourseID, Courses.CourseName;


WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS TotalResources
    FROM Resources
    GROUP BY CourseID
)
SELECT * FROM ResourceCounts;
