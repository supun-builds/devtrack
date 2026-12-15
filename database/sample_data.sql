USE devtrack;
-- Optional sample tasks. Create the single intern account through setup.php first.
INSERT INTO tasks(task_code,project_id,title,description,task_type,priority,status,assigned_date,due_date)
SELECT 'DEV-SAMPLE-1',id,'Explore DevTrack requirements','Review the project SRS and acceptance criteria.','Research','High','To Do',CURDATE(),DATE_ADD(CURDATE(),INTERVAL 2 DAY) FROM projects WHERE name='General' LIMIT 1;
