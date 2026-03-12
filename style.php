<?php
header("Content-type: text/css");
?>

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    margin: 0;
    padding: 0;
}

.container {
    width: 800px;
    margin: 50px auto;
    background: #fff;
    padding: 30px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
    border-radius: 12px;
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 12px;
    text-align: center;
}

th {
    background-color: #007BFF;
    color: #fff;
}

tr:nth-child(even) {
    background-color: #f9f9f9;
}

a.button, button.button {
    display: inline-block;
    padding: 8px 15px;
    margin: 5px 2px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

a.button.delete {
    background-color: #dc3545;
}

a.button:hover, button.button:hover {
    opacity: 0.9;
}

form .form-group {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

form .form-group label {
    margin-bottom: 5px;
    font-weight: bold;
}

form .form-group input {
    padding: 10px;
    border-radius: 5px;
    border: 1px solid #ccc;
}