<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
  <style>
/* Define table styles */
.styled-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

/* Apply styles to table header */
.styled-table thead th {
  background-color: #f9f9f9;
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}

/* Apply styles to table body rows */
.styled-table tbody td {
  border: 1px solid #ddd;
  padding: 8px;
}

/* Alternate row background color */
.styled-table tbody tr:nth-child(even) {
  background-color: #f2f2f2;
}

  </style>
</head>
<body>
<table class="styled-table">
  <thead>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Age</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>John Doe</td>
      <td>john@example.com</td>
      <td>25</td>
    </tr>
    <tr>
      <td>Jane Smith</td>
      <td>jane@example.com</td>
      <td>30</td>
    </tr>
    <!-- Add more rows as needed -->
  </tbody>
</table>

</body>
</html>