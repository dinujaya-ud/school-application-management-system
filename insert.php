<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Please submit the form.");
}

// $conn = new mysqli("localhost", "root", "", "school_db");


$fields = [
    "scl_name",
    "ref_no",
    "grade",
    "year_of_addmi",
    "appli_date",
    "admission_type",
    "full_name",
    "name_w_initials",
    "b_day",
    "b_cert_no",
    "gender",
    "nationality",
    "m_tongue",
    "st_id",
    "res_addr",
    "city",
    "district",
    "post_c",
    "prev_scl_name",
    "lst_grade",
    "reason_tr",
    "p1_name",
    "p1_rel",
    "p2_number",
    "p2_email",
    "em_name",
    "em_rel",
    "em_num",
    "doc_birth_cert",
    "doc_leaving_cert",
    "doc_proof_residence",
    "doc_parent_id",
    "doc_photo",
    "doc_other",
    "doc_other_text",
    "legal_gur_name",
    "sign",
    "f_date",
    "received_by",
    "received_date"
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = $_POST[$field] ?? "";
}

/* Unchecked document boxes are not sent by the form, so store them as 0. */
$checkboxes = [
    "doc_birth_cert",
    "doc_leaving_cert",
    "doc_proof_residence",
    "doc_parent_id",
    "doc_photo",
    "doc_other"
];

foreach ($checkboxes as $checkbox) {
    $data[$checkbox] = isset($_POST[$checkbox]) ? 1 : 0;
}

$data["gender"] = $_POST["gender"] ?? null;

try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=school_db;charset=utf8mb4",
        "root",
        ""
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $columns = implode(
        ", ",
        array_map(function ($field) {
            return "`" . $field . "`";
        }, $fields)
    );

    $placeholders = implode(
        ", ",
        array_map(function ($field) {
            return ":" . $field;
        }, $fields)
    );

    $sql = "INSERT INTO school_applications ($columns)
            VALUES ($placeholders)";

    $stmt = $conn->prepare($sql);
    $stmt->execute($data);

    echo "Application saved successfully.";

} catch (PDOException $error) {
    echo "Could not save the application. Check that the table columns match the form input names.";
}