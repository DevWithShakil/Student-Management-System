<!DOCTYPE html>
<html>

<head>
    <title>Student Management</title>

    <style>
    * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  color: #333;
}

body {
  background-color: #f9f9f9;
  padding: 30px;
}

/* Container for the page */
.container {
  max-width: 900px;
  margin: 0 auto;
  background: #fff;
  padding: 20px 30px;
  border-radius: 8px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

/* Add New Student link styling */
a[href="add.php"] {
  margin-bottom: 20px;
  text-decoration: none;
  background-color: #007bff;
  color: white;
  padding: 10px 18px;
  border-radius: 5px;
  font-weight: 600;
  transition: background-color 0.3s ease;
}
a[href="add.php"]:hover {
  background-color: #0056b3;
}

.add_stu{
    text-align: center;
    margin-top: 40px;
}

/* Table styling */
table {
  width: 100%;
  border-collapse: collapse;
  box-shadow: 0 2px 15px rgba(64, 64, 64, 0.1);
  border-radius: 8px;
  overflow: hidden;
}

th,
td {
  padding: 15px 20px;
  text-align: left;
}

th {
  background-color: #007bff;
  color: white;
  font-weight: 600;
}

tr:nth-child(even) {
  background-color: #f1f1f1;
}

tr:hover {
  background-color: #d6e4ff;
  cursor: default;
}

/* Action links (Edit, Delete) */
td a {
  color: #007bff;
  text-decoration: none;
  margin-right: 12px;
  font-weight: 500;
}
td a:hover {
  text-decoration: underline;
}

/* Confirm delete link color */
td a[onclick] {
  color: #dc3545;
}

td a[onclick]:hover {
  color: #a71d2a;
}
    </style>
</head>

<body>
    <h2 style="text-align:center; font-size:40px;">Student Management System</h2> <br>
    <hr>