<?php
include('connection.php');

function clean($data) {
    return htmlspecialchars(trim($data));
}

/* p1.php */
$marital_status = $_POST['maritalStatus'] ?? '';
$full_name = clean($_POST['fullName'] ?? '');
$initials_name = clean($_POST['initialsName'] ?? '');
$dob = (!empty($_POST['dob'])) ? $_POST['dob'] : null;
$sex = $_POST['sex'] ?? '';
$social_status = $_POST['status'] ?? '';
$address = clean($_POST['address'] ?? '');
$city = clean($_POST['city'] ?? '');
$grama_seva = clean($_POST['gramaSeva'] ?? '');
$electorate = clean($_POST['electorate'] ?? '');
$district = clean($_POST['district'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$mobile = clean($_POST['mobile'] ?? '');
$email = clean($_POST['email'] ?? '');
$nic = clean($_POST['nic'] ?? '');
$passport = clean($_POST['passport'] ?? '');
$nic_file_path = '';
if (isset($_FILES['nicFile']) && $_FILES['nicFile']['error'] == 0) {
    $nic_file_path = "uploads/NIC_" . $nic . "." . pathinfo($_FILES['nicFile']['name'], PATHINFO_EXTENSION);
    move_uploaded_file($_FILES['nicFile']['tmp_name'], $nic_file_path);
}

/* p2.php */
$is_citizen = ($_POST['citizen'] ?? '') === 'Yes';
$work_authorized = isset($_POST['work_authorized']) ? $_POST['work_authorized'] : null;
$employed_before = ($_POST['employedBefore'] ?? '') === 'Yes';
$employment_details = clean($_POST['employmentDetails'] ?? '');
$crime_convicted = ($_POST['crimeConvicted'] ?? '') === 'Yes';
$crime_details = clean($_POST['crimeDetails'] ?? '');
$sinhala_reading = isset($_POST['sinhalaReading']);
$sinhala_writing = isset($_POST['sinhalaWriting']);
$sinhala_speaking = isset($_POST['sinhalaSpeaking']);
$english_reading = isset($_POST['englishReading']);
$english_writing = isset($_POST['englishWriting']);
$english_speaking = isset($_POST['englishSpeaking']);
$tamil_reading = isset($_POST['tamilReading']);
$tamil_writing = isset($_POST['tamilWriting']);
$tamil_speaking = isset($_POST['tamilSpeaking']);
$other_language = clean($_POST['otherLanguage'] ?? '');
$other_reading = isset($_POST['otherReading']);
$other_writing = isset($_POST['otherWriting']);
$other_speaking = isset($_POST['otherSpeaking']);

/* p3.php */
$ol_year = $_POST['year'] ?? '';
$ol_index_number = $_POST['indexNumber'] ?? '';
$subject1 = "Sinhala/Tamil";
$grade1 = $_POST['grade1'] ?? '';
$subject2 = "English";
$grade2 = $_POST['grade2'] ?? '';
$subject3 = "Mathematics";
$grade3 = $_POST['grade3'] ?? '';
$subject4 = $_POST['subject4'] ?? '';
$grade4 = $_POST['grade4'] ?? '';
$subject5 = $_POST['subject5'] ?? '';
$grade5 = $_POST['grade5'] ?? '';
$subject6 = $_POST['subject6'] ?? '';
$grade6 = $_POST['grade6'] ?? '';
$ol_doc_path = '';
if (isset($_FILES['supportingDocument']) && $_FILES['supportingDocument']['error'] == 0) {
    $ol_doc_path = "uploads/OL_{$nic}.pdf";
    move_uploaded_file($_FILES['supportingDocument']['tmp_name'], $ol_doc_path);
}

/* p4.php */
$al_first_year = is_numeric($_POST['year1'] ?? null) ? (int)$_POST['year1'] : null;
$al_first_index_number = $_POST['indexNumber1'] ?? '';
$al_first_subject1 = $_POST['subject1_1'] ?? '';
$al_first_grade1 = $_POST['grade1_1'] ?? '';
$al_first_subject2 = $_POST['subject1_2'] ?? '';
$al_first_grade2 = $_POST['grade1_2'] ?? '';
$al_first_subject3 = $_POST['subject1_3'] ?? '';
$al_first_grade3 = $_POST['grade1_3'] ?? '';
$al_first_doc_path = '';
if ($_FILES['supportingDocument1']['error'] == 0) {
    $al_first_doc_path = "uploads/AL_First_{$nic}.pdf";
    move_uploaded_file($_FILES['supportingDocument1']['tmp_name'], $al_first_doc_path);
}
$al_final_year = is_numeric($_POST['year2'] ?? null) ? (int)$_POST['year2'] : null;
$al_final_index_number = $_POST['indexNumber2'] ?? '';
$al_final_subject1 = $_POST['subject2_1'] ?? '';
$al_final_grade1 = $_POST['grade2_1'] ?? '';
$al_final_subject2 = $_POST['subject2_2'] ?? '';
$al_final_grade2 = $_POST['grade2_2'] ?? '';
$al_final_subject3 = $_POST['subject2_3'] ?? '';
$al_final_grade3 = $_POST['grade2_3'] ?? '';
$al_final_doc_path = '';
if ($_FILES['supportingDocument2']['error'] == 0) {
    $al_final_doc_path = "uploads/AL_Final_{$nic}.pdf";
    move_uploaded_file($_FILES['supportingDocument2']['tmp_name'], $al_final_doc_path);
}

/* p5.php */
$option1_title = clean($_POST['option1Text'] ?? '');
$option2_title = clean($_POST['option2Text'] ?? '');
$option1_file_path = '';
$option2_file_path = '';
if (isset($_FILES['option1File']) && $_FILES['option1File']['error'] == 0) {
    $option1_file_path = "uploads/{$nic}_Option1_" . pathinfo($_FILES['option1File']['name'], PATHINFO_FILENAME) . ".pdf";
    move_uploaded_file($_FILES['option1File']['tmp_name'], $option1_file_path);
}
if (isset($_FILES['option2File']) && $_FILES['option2File']['error'] == 0) {
    $option2_file_path = "uploads/{$nic}_Option2_" . pathinfo($_FILES['option2File']['name'], PATHINFO_FILENAME) . ".pdf";
    move_uploaded_file($_FILES['option2File']['tmp_name'], $option2_file_path);
}

/* p6.php */
$ref1_name = $_POST['name1'] ?? '';
$ref1_email = $_POST['email1'] ?? '';
$ref1_company = $_POST['company1'] ?? '';
$ref1_phone = $_POST['phone1'] ?? '';
$ref1_address = $_POST['address1'] ?? '';
$ref2_name = $_POST['name2'] ?? '';
$ref2_email = $_POST['email2'] ?? '';
$ref2_company = $_POST['company2'] ?? '';
$ref2_phone = $_POST['phone2'] ?? '';
$ref2_address = $_POST['address2'] ?? '';
$ref3_name = $_POST['name3'] ?? '';
$ref3_email = $_POST['email3'] ?? '';
$ref3_company = $_POST['company3'] ?? '';
$ref3_phone = $_POST['phone3'] ?? '';
$ref3_address = $_POST['address3'] ?? '';

/* p7.php */
$organization1 = $_POST['organization1'] ?? '';
$phone1 = $_POST['phone1'] ?? '';
$address1 = $_POST['address1'] ?? '';
$supervisor1 = $_POST['supervisor1'] ?? '';
$job_title1 = $_POST['jobTitle1'] ?? '';
$salary_start1 = is_numeric($_POST['salaryStart1']) ? floatval($_POST['salaryStart1']) : null;
$salary_end1 = is_numeric($_POST['salaryEnd1']) ? floatval($_POST['salaryEnd1']) : null;
$responsibilities1 = $_POST['responsibilities1'] ?? '';
$from1 = (!empty($_POST['from1'])) ? $_POST['from1'] : null;
$to1 = (!empty($_POST['to1'])) ? $_POST['to1'] : null;
$reason_leaving1 = $_POST['reasonLeaving1'] ?? '';
$contact_reference1 = ($_POST['contactReference1'] ?? '') === 'Yes';
$organization2 = $_POST['organization2'] ?? '';
$phone2 = $_POST['phone2'] ?? '';
$address2 = $_POST['address2'] ?? '';
$supervisor2 = $_POST['supervisor2'] ?? '';
$job_title2 = $_POST['jobTitle2'] ?? '';
$salary_start2 = is_numeric($_POST['salaryStart2']) ? floatval($_POST['salaryStart2']) : null;
$salary_end2 = is_numeric($_POST['salaryEnd2']) ? floatval($_POST['salaryEnd2']) : null;
$responsibilities2 = $_POST['responsibilities2'] ?? '';
$from2 = (!empty($_POST['from2'])) ? $_POST['from2'] : null;
$to2 = (!empty($_POST['to2'])) ? $_POST['to2'] : null;
$reason_leaving2 = $_POST['reasonLeaving2'] ?? '';
$contact_reference2 = ($_POST['contactReference2'] ?? '') === 'Yes';

/* p8.php */
$declaration_agreed = isset($_POST['certifyCheckbox']);
$declaration_date = $_POST['date'] ?? date('Y-m-d');


$params = [
    $marital_status, $full_name, $initials_name, $dob, $sex, $social_status, $address, $city, $grama_seva, $electorate, $district,
    $phone, $mobile, $email, $nic, $passport, $nic_file_path,
    $sinhala_reading, $sinhala_writing, $sinhala_speaking, $english_reading, $english_writing, $english_speaking,
    $tamil_reading, $tamil_writing, $tamil_speaking, $other_language, $other_reading, $other_writing, $other_speaking,
    $is_citizen, $work_authorized, $employed_before, $employment_details, $crime_convicted, $crime_details,
    $ol_year, $ol_index_number, $subject1, $grade1, $subject2, $grade2, $subject3, $grade3, $subject4, $grade4, $subject5, $grade5, $subject6, $grade6, $ol_doc_path,
    $al_first_year, $al_first_index_number, $al_first_subject1, $al_first_grade1, $al_first_subject2, $al_first_grade2, $al_first_subject3, $al_first_grade3, $al_first_doc_path,
    $al_final_year, $al_final_index_number, $al_final_subject1, $al_final_grade1, $al_final_subject2, $al_final_grade2, $al_final_subject3, $al_final_grade3, $al_final_doc_path,
    $option1_title, $option1_file_path, $option2_title, $option2_file_path,
    $ref1_name, $ref1_email, $ref1_company, $ref1_phone, $ref1_address,
    $ref2_name, $ref2_email, $ref2_company, $ref2_phone, $ref2_address,
    $ref3_name, $ref3_email, $ref3_company, $ref3_phone, $ref3_address,
    $organization1, $phone1, $address1, $supervisor1, $job_title1, $salary_start1, $salary_end1, $responsibilities1, $from1, $to1, $reason_leaving1, $contact_reference1,
    $organization2, $phone2, $address2, $supervisor2, $job_title2, $salary_start2, $salary_end2, $responsibilities2, $from2, $to2, $reason_leaving2, $contact_reference2,
    $declaration_agreed, $declaration_date
];

$types = '';
foreach ($params as $param) {
    if (is_int($param)) $types .= 'i';
    elseif (is_float($param)) $types .= 'd';
    elseif (is_bool($param)) $types .= 'i';
    else $types .= 's';
}

$nic = trim($_POST['nic'] ?? '');

//Check for existing NIC
$checkStmt = $con->prepare("SELECT id FROM applications WHERE nic = ?");
$checkStmt->bind_param("s", $nic);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {
    echo "<script>alert('This NIC has already been used. Duplicate submissions are not allowed.'); window.history.back();</script>";
    exit;
}


$sql = "INSERT INTO applications (
    marital_status, full_name, initials_name, dob, gender, social_status, address, city, grama_seva, electorate, district,
    phone, mobile, email, nic, passport, nic_file_path,
    sinhala_reading, sinhala_writing, sinhala_speaking, english_reading, english_writing, english_speaking,
    tamil_reading, tamil_writing, tamil_speaking, other_language, other_reading, other_writing, other_speaking,
    is_citizen, work_authorized, employed_before, employment_details, crime_convicted, crime_details,
    ol_year, ol_index_number, subject1, grade1, subject2, grade2, subject3, grade3, subject4, grade4, subject5, grade5, subject6, grade6, ol_doc_path,
    al_first_year, al_first_index_number, al_first_subject1, al_first_grade1, al_first_subject2, al_first_grade2, al_first_subject3, al_first_grade3, al_first_doc_path,
    al_final_year, al_final_index_number, al_final_subject1, al_final_grade1, al_final_subject2, al_final_grade2, al_final_subject3, al_final_grade3, al_final_doc_path,
    option1_title, option1_file_path, option2_title, option2_file_path,
    ref1_name, ref1_email, ref1_company, ref1_phone, ref1_address,
    ref2_name, ref2_email, ref2_company, ref2_phone, ref2_address,
    ref3_name, ref3_email, ref3_company, ref3_phone, ref3_address,
    organization1, phone1, address1, supervisor1, job_title1, salary_start1, salary_end1, responsibilities1, from1, to1, reason_leaving1, contact_reference1,
    organization2, phone2, address2, supervisor2, job_title2, salary_start2, salary_end2, responsibilities2, from2, to2, reason_leaving2, contact_reference2,
    declaration_agreed, declaration_date
) VALUES (" . rtrim(str_repeat('?,', count($params)), ',') . ")";

$stmt = $con->prepare($sql);
$stmt->bind_param($types, ...$params);

if ($stmt->execute()) {
    header("Location: success.php");
    exit;
} else {
    echo "<div class='alert alert-danger'>❌ Failed to save application: " . $stmt->error . "</div>";
}

