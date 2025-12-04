<?php

include 'functions/db.php';

function getAllVisitors() {
    $conn = Connect();

    $query = 'SELECT * FROM visitors';
    $result = $conn->query($query);
    $data =[];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function findVisitor($find = null, $to = null, $from = null){
    $conn = Connect();

    $query = "SELECT * FROM visitors WHERE 1=1";

    $params = [];
    $types = "";

    if (!empty($from)) {
        $query .= " AND date_of_visit >= ?";
        $params[] = $from;
        $types .= "s";
    }

    if (!empty($to)) {
        $query .= " AND date_of_visit <= ?";
        $params[] = $to;
        $types .= "s";
    }

    if (!empty($find)) {
        $query .= " AND (first_name LIKE ? 
                     OR last_name LIKE ?
                     OR address LIKE ?
                     OR school_office LIKE ?
                     OR purpose LIKE ?)";

        $searchTerm = "%$find%";
        $params = array_merge($params, [$searchTerm, $searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        $types .= "sssss";
    }

    $stmt = $conn->prepare($query);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    // Execute query
    $stmt->execute();

    // Fetch results
    $result = $stmt->get_result();

    $data=[]; //data set
    while($row = $result->fetch_assoc()){
        $data[] = $row;
    }
    $conn->close();
    return $data;
}

function deleteVisitor($v_id){
    $conn = Connect();

    $query = "DELETE FROM visitors WHERE id='$v_id'";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}

function addVisitor($visitorFirstName, $visitorLastName, $visitDate, $visitTime, $address, $contact, $institution, $purpose){
    $conn = Connect();

    $query = "INSERT INTO visitors
                (first_name, last_name, date_of_visit, time_of_visit, address, contact, school_office, purpose)
                VALUES
                ('$visitorFirstName', '$visitorLastName', '$visitDate', '$visitTime', '$address', '$contact', '$institution', '$purpose')";
    $result = $conn->query($query); 
    $conn->close();
    if($result) return true; 
    
    return false;
}

function countAllVisitors() {
    $conn = Connect();

    $query = 'SELECT COUNT(*) AS total FROM visitors';
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function countExamVisitors() {
    $conn = Connect();

    $query = 'SELECT COUNT(*) AS total FROM visitors WHERE purpose = "Exam" OR "exam"';
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function countOtherVisitors() {
    $conn = Connect();

    $query = 'SELECT COUNT(*) AS total FROM visitors WHERE purpose != "Exam" OR "exam"';
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $conn->close();
    return $row['total'];
}

function getVisitorById($id) {
    $conn = Connect();

    $stmt = $conn->prepare("SELECT * FROM visitors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $visitor = $result->fetch_assoc();

    $stmt->close();
    $conn->close();

    return $visitor;
}

function updateVisitor($id, $data) {
    $conn = Connect();

    $sql = "UPDATE visitors SET 
        first_name = ?, 
        last_name = ?,
        date_of_visit = ?, 
        time_of_visit = ?, 
        address = ?, 
        contact = ?, 
        school_office = ?, 
        purpose = ?
        WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssssi",
        $data['first_name'],
        $data['last_name'],
        $data['date_of_visit'],
        $data['time_of_visit'],
        $data['address'],
        $data['contact'],
        $data['school_office'],
        $data['purpose'],
        $id
    );

    return $stmt->execute();
}
