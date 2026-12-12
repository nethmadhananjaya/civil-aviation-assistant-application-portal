<?php
include('connection.php');
$id = $_GET['id'] ?? 0;

$stmt = $con->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

function displayYesNo($value) {
    if ($value === '1' || $value === 1) return 'Yes';
    if ($value === '0' || $value === 0) return 'No';
    return '';
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Application View</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: var(--bs-primary-bg-subtle);
    }
    .logo {
        max-height: 80px;
        display: block;
        margin: 20px auto;
    }
    .section-card {
        border: 2px solid #0d6efd !important;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
    }
</style>

</head>
<body class="p-4">
    
    <div class="card">
        <div class="card-body">

            <img src="images/logo.png" alt="Logo" class="logo mx-auto">
            <h2 class="mb-4 text-center">Application for Civil Aviation Assistant</h2>
    
    
    <?php if ($data): ?>
        <!-- General Information -->
        <h4 class="mt-4">General Information</h4>
        <div class="container">
        <div class="row">
            <div class="col-md-4"><strong>Marital Status:</strong> <?= htmlspecialchars($data['marital_status']) ?></div>
            <div class="col-md-4"><strong>Full Name:</strong> <?= htmlspecialchars($data['full_name']) ?></div>
            <div class="col-md-4"><strong>Name with Initials:</strong> <?= htmlspecialchars($data['initials_name']) ?></div>

            <div class="col-md-4"><strong>Date of Birth:</strong> <?= htmlspecialchars($data['dob']) ?></div>
            <div class="col-md-4"><strong>Sex:</strong> <?= htmlspecialchars($data['gender']) ?></div>
            <div class="col-md-4"><strong>Social Status:</strong> <?= htmlspecialchars($data['social_status']) ?></div>

            <div class="col-md-4"><strong>Address:</strong> <?= htmlspecialchars($data['address']) ?></div>
            <div class="col-md-4"><strong>City:</strong> <?= htmlspecialchars($data['city']) ?></div>
            <div class="col-md-4"><strong>Grama Seva Division:</strong> <?= htmlspecialchars($data['grama_seva']) ?></div>

            <div class="col-md-4"><strong>Electorate:</strong> <?= htmlspecialchars($data['electorate']) ?></div>
            <div class="col-md-4"><strong>District:</strong> <?= htmlspecialchars($data['district']) ?></div>
            <div class="col-md-4"><strong>Landline:</strong> <?= htmlspecialchars($data['phone']) ?></div>

            <div class="col-md-4"><strong>Mobile:</strong> <?= htmlspecialchars($data['mobile']) ?></div>
            <div class="col-md-4"><strong>Email:</strong> <?= htmlspecialchars($data['email']) ?></div>
            <div class="col-md-4"><strong>Passport:</strong> <?= htmlspecialchars($data['passport']) ?></div>

            <div class="col-md-4"><strong>NIC:</strong> <?= htmlspecialchars($data['nic']) ?></div>
            <div class="col-md-4">
                <strong>NIC File:</strong>
                <?php if (!empty($data['nic_file_path'])): ?>
                    <a href="<?= htmlspecialchars($data['nic_file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">View/Download PDF</a>
                <?php else: ?>
                    Not uploaded
                <?php endif; ?>
            </div>
        </div>
        </div>
        

        <!-- Language Proficiency -->
        <h4 class="mt-4">Language Proficiency</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Language</th>
                            <th>Reading</th>
                            <th>Writing</th>
                            <th>Speaking</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Sinhala</strong></td>
                            <td><?= displayYesNo($data['sinhala_reading']) ?></td>
                            <td><?= displayYesNo($data['sinhala_writing']) ?></td>
                            <td><?= displayYesNo($data['sinhala_speaking']) ?></td>
                        </tr>
                        <tr>
                            <td><strong>English</strong></td>
                            <td><?= displayYesNo($data['english_reading']) ?></td>
                            <td><?= displayYesNo($data['english_writing']) ?></td>
                            <td><?= displayYesNo($data['english_speaking']) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tamil</strong></td>
                            <td><?= displayYesNo($data['tamil_reading']) ?></td>
                            <td><?= displayYesNo($data['tamil_writing']) ?></td>
                            <td><?= displayYesNo($data['tamil_speaking']) ?></td>
                        </tr>
                        <?php if (!empty($data['other_language'])): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($data['other_language']) ?></strong></td>
                            <td><?= displayYesNo($data['other_reading']) ?></td>
                            <td><?= displayYesNo($data['other_writing']) ?></td>
                            <td><?= displayYesNo($data['other_speaking']) ?></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>


        <!-- Additional Information -->
        <h4 class="mt-4">Additional Information</h4>
        <ul>
            <li><strong>Are you a citizen of Sri Lanka?: </strong><?= displayYesNo($data['is_citizen']) ?></li>
            <li><strong>If no, are you authorized to work in Sri Lanka?:</strong> <?= displayYesNo($data['work_authorized']) ?></li>
            <li><strong>Had you been employed earlier?: </strong><?= displayYesNo($data['employed_before']) ?></li>
            <li><strong>If so, when and where?: </strong><?= htmlspecialchars($data['employment_details']) ?></li>
            <li><strong>Have you ever been convicted of a crime?: </strong><?= displayYesNo($data['crime_convicted']) ?></li>
            <li><strong>If yes, explain: </strong><?= htmlspecialchars($data['crime_details']) ?></li>
        </ul>


        <!-- O/L Education -->
        <h4 class="mt-4">O/L Education</h4>
        <div><strong>Year:</strong> <?= htmlspecialchars($data['ol_year']) ?></div>
        <div><strong>Index Number:</strong> <?= htmlspecialchars($data['ol_index_number']) ?></div>
        <ul>
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <?php if (!empty($data["subject$i"]) && !empty($data["grade$i"])): ?>
                    <li><?= htmlspecialchars($data["subject$i"]) ?> - <?= htmlspecialchars($data["grade$i"]) ?></li>
                <?php endif; ?>
            <?php endfor; ?>
        </ul>
        <?php if (!empty($data['ol_doc_path'])): ?>
        <div>
            <strong>O/L Support File:</strong>
            <a href="<?= htmlspecialchars($data['ol_doc_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    View/Download PDF
            </a>
        </div>
        <?php else: ?><div><strong>O/L Support File:</strong> Not uploaded</div>
        <?php endif; ?><br>
        

        <!-- A/L Education -->
        <h4 class="mt-4">A/L Education</h4>
            <div class="row">
                <!-- First Sitting -->
                <div class="col-md-6">
                    <div class="border p-3 mb-3 h-100">
                        <h5>First Sitting</h5>
                        <div><strong>Year:</strong> <?= htmlspecialchars($data['al_first_year']) ?></div>
                        <div><strong>Index Number:</strong> <?= htmlspecialchars($data['al_first_index_number']) ?></div>
                        <ul>
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                                <?php if (!empty($data["al_first_subject$i"]) && !empty($data["al_first_grade$i"])): ?>
                                    <li><?= htmlspecialchars($data["al_first_subject$i"]) ?> - <?= htmlspecialchars($data["al_first_grade$i"]) ?></li>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </ul>
                        <div>
                            <strong>A/L First Sitting Support File:</strong><br>
                            <?php if (!empty($data['al_first_doc_path'])): ?>
                                <a href="<?= htmlspecialchars($data['al_first_doc_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">View/Download PDF</a>
                            <?php else: ?>
                                Not uploaded
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Final Sitting -->
                <div class="col-md-6">
                    <div class="border p-3 mb-3 h-100">
                        <h5>Final Sitting</h5>
                        <div><strong>Year:</strong> <?= htmlspecialchars($data['al_final_year'] ?? '') ?></div>
                        <div><strong>Index Number:</strong> <?= htmlspecialchars($data['al_final_index_number'] ?? '') ?></div>
                        <ul>
                            <?php for ($i = 1; $i <= 3; $i++): ?>
                                <?php if (!empty($data["al_final_subject$i"]) && !empty($data["al_final_grade$i"])): ?>
                                    <li><?= htmlspecialchars($data["al_final_subject$i"]) ?> - <?= htmlspecialchars($data["al_final_grade$i"]) ?></li>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </ul>
                        <div>
                            <strong>A/L Final Sitting Support File:</strong><br>
                            <?php if (!empty($data['al_final_doc_path'])): ?>
                                <a href="<?= htmlspecialchars($data['al_final_doc_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">View/Download PDF</a>
                            <?php else: ?>
                                Not uploaded
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>


        <!-- Other Qualifications -->
        <h4 class="mt-4">Other Qualifications</h4>
            <div class="row">
                <!-- Option 01 -->
                <div class="col-md-6">
                    <div class="border p-3 mb-3 h-100">
                        <div><strong>Option 01:</strong> <?= htmlspecialchars($data['option1_title']) ?></div>
                        <div>
                            <strong>Qualification 01 Support File:</strong><br>
                            <?php if (!empty($data['option1_file_path'])): ?>
                                <a href="<?= htmlspecialchars($data['option1_file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">View/Download PDF</a>
                            <?php else: ?>
                                Not uploaded
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Option 02 -->
                <div class="col-md-6">
                    <div class="border p-3 mb-3 h-100">
                        <div><strong>Option 02:</strong> <?= htmlspecialchars($data['option2_title']) ?></div>
                        <div>
                            <strong>Qualification 02 Support File:</strong><br>
                            <?php if (!empty($data['option2_file_path'])): ?>
                                <a href="<?= htmlspecialchars($data['option2_file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">View/Download PDF</a>
                            <?php else: ?>
                                Not uploaded
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>


        <!-- References -->
        <h4 class="mt-4">References</h4>
            <div class="row">
                <?php for ($i = 1; $i <= 3; $i++): ?>
                <?php if (!empty($data["ref{$i}_name"])): ?>
                    <div class="col-md-4">
                        <div class="border p-3 mb-3 h-100">
                        <h5>Reference <?= $i ?>:</h5>
                            <ul class="list-unstyled mb-0">
                                <li><strong>Name:</strong> <?= htmlspecialchars($data["ref{$i}_name"]) ?></li>
                                <li><strong>Email:</strong> <?= htmlspecialchars($data["ref{$i}_email"]) ?></li>
                                <li><strong>Company:</strong> <?= htmlspecialchars($data["ref{$i}_company"]) ?></li>
                                <li><strong>Phone:</strong> <?= htmlspecialchars($data["ref{$i}_phone"]) ?></li>
                                <li><strong>Address:</strong> <?= htmlspecialchars($data["ref{$i}_address"]) ?></li>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
                <?php endfor; ?>
            </div>
            <br>

       <!-- Previous Employment -->
        <h4 class="mt-4">Previous Employment</h4>
            <div class="row">
                <?php
                $hasEmploymentData = false;
                for ($i = 1; $i <= 2; $i++) {
                    if (!empty($data["organization$i"])) {
                        $hasEmploymentData = true;
                        ?>
                        <div class="col-md-6">
                            <div class="border p-3 mb-3 h-100">
                                <h5>Employment <?= $i ?>:</h5>
                                <ul class="list-unstyled mb-0">
                                    <li><strong>Organization:</strong> <?= htmlspecialchars($data["organization$i"]) ?></li>
                                    <li><strong>Phone:</strong> <?= htmlspecialchars($data["phone$i"]) ?></li>
                                    <li><strong>Address:</strong> <?= htmlspecialchars($data["address$i"]) ?></li>
                                    <li><strong>Supervisor:</strong> <?= htmlspecialchars($data["supervisor$i"]) ?></li>
                                    <li><strong>Job Title:</strong> <?= htmlspecialchars($data["job_title$i"]) ?></li>
                                    <li><strong>Starting Salary:</strong> Rs.<?= htmlspecialchars($data["salary_start$i"]) ?></li>
                                    <li><strong>Ending Salary:</strong> Rs.<?= htmlspecialchars($data["salary_end$i"]) ?></li>
                                    <li><strong>Responsibilities:</strong> <?= htmlspecialchars($data["responsibilities$i"]) ?></li>
                                    <li><strong>From:</strong> <?= htmlspecialchars($data["from$i"]) ?></li>
                                    <li><strong>To:</strong> <?= htmlspecialchars($data["to$i"]) ?></li>
                                    <li><strong>Contact Supervisor?:</strong> <?= displayYesNo($data["contact_reference$i"] ?? '0') ?></li>
                                </ul>
                            </div>
                        </div>
                        <?php
                    }
                }

                if (!$hasEmploymentData): ?>
                    <div class="col-3">
                        Data not entered
                    </div>
                <?php endif; ?>
            </div>


        <!-- Declaration -->
        <h4 class="mt-4">Declaration</h4>
        <p>I certify that the particulars furnished above are true and complete to the best of my knowledge.</p>
        <p><strong>Declaration Agreed:</strong> Yes</p>
        <p><strong>Date:</strong> <?= htmlspecialchars($data['declaration_date']) ?></p>

        <?php else: ?>
            <div class="alert alert-danger">Application not found.</div>
        <?php endif; ?>
            <div class="d-flex justify-content-end mb-3">
                <a href="admin.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>

</body>
</html>
