<!DOCTYPE html>
<html>
<head>
    <title>SQL Functions Demo</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 8px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>SQL Functions Demonstration</h2>

<table>
<tr>
    <th>SQL Function</th>
    <th>Description</th>
    <th>Example Code</th>
    <th>Example Output</th>
</tr>

<tr>
    <td>COUNT()</td>
    <td>Counts number of records</td>
    <td>SELECT COUNT(*) FROM employees;</td>
    <td><a href="count.php">View Output</a></td>
</tr>

<tr>
    <td>AVG()</td>
    <td>Calculates average salary</td>
    <td>SELECT AVG(salary) FROM employees;</td>
    <td><a href="avg.php">View Output</a></td>
</tr>

<tr>
    <td>UPPER()</td>
    <td>Converts text to uppercase</td>
    <td>SELECT UPPER(name) FROM employees;</td>
    <td><a href="upper.php">View Output</a></td>
</tr>

<tr>
    <td>NOW()</td>
    <td>Returns current date and time</td>
    <td>SELECT NOW();</td>
    <td><a href="now.php">View Output</a></td>
</tr>

</table>

</body>
</html>
