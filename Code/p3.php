<?php
include('connection.php');

//Fetch subjects
$sql = "SELECT * FROM olsubject";
$result = mysqli_query($con, $sql);
if ($result) {
    $subjects = mysqli_fetch_all($result, MYSQLI_ASSOC);
} else {
    die("Query failed: " . mysqli_error($con));
}

//Fetch grades
$sql_grades = "SELECT * FROM `grades`";
$result_grades = mysqli_query($con, $sql_grades);
if ($result_grades) {
    $grades = mysqli_fetch_all($result_grades, MYSQLI_ASSOC);
} else {
    die("Query failed: " . mysqli_error($con));
}

mysqli_close($con);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    //Validate Year
    if (empty($_POST['year'])) {
        $errors[] = "Year is required.";
    }

    //Validate Index Number
    if (empty($_POST['indexNumber'])) {
        $errors[] = "Index Number is required.";
    }

    //Validate Supporting Document
    if (isset($_FILES['supportingDocument']) && $_FILES['supportingDocument']['error'] == 0) {
        $file = $_FILES['supportingDocument'];
        $allowedMimeTypes = ['application/pdf'];
        $maxFileSize = 2 * 1024 * 1024;

        if (!in_array($file['type'], $allowedMimeTypes)) {
            $errors[] = "The uploaded file must be a PDF.";
        }

        if ($file['size'] > $maxFileSize) {
            $errors[] = "The file size must not exceed 2MB.";
        }
    } else {
        $errors[] = "You must upload a supporting document (PDF).";
    }

    //Validate fixed subject grades(subject 1,2,3)
    for ($i = 1; $i <= 3; $i++) {
        if (empty($_POST["grade$i"])) {
            $errors[] = "Grade for subject $i is required.";
        }
    }

    //Validate subject and grade for subjects(subject 4,5,6)
    $selectedSubjects = [];
    for ($i = 4; $i <= 6; $i++) {
        $subjectKey = "subject$i";
        $gradeKey = "grade$i";

        if (empty($_POST[$subjectKey])) {
            $errors[] = "Subject $i must be selected.";
        } else {
            $selectedSubjects[] = $_POST[$subjectKey];
        }

        if (empty($_POST[$gradeKey])) {
            $errors[] = "Grade for subject $i is required.";
        }
    }

    //Check for duplicates in subject4–subject6
    if (count($selectedSubjects) !== count(array_unique($selectedSubjects))) {
        $errors[] = "Duplicate subjects selected. Each subject must be unique.";
    }

    if (empty($errors)) {
        $uploadDir = "uploads/";
        $uploadFilePath = $uploadDir . basename($_FILES['supportingDocument']['name']);

        if (move_uploaded_file($_FILES['supportingDocument']['tmp_name'], $uploadFilePath)) {
            echo "<p class='text-success'>File uploaded successfully!</p>";
        } else {
            echo "<p class='text-danger'>Failed to upload the file.</p>";
        }

        echo "<p class='text-success'>Form submitted successfully!</p>";
    } else {
        foreach ($errors as $error) {
            echo "<p class='text-danger'>$error</p>";
        }
    }
}
?>

<div class="card">
    <div class="card-body">
        <h2>EDUCATION</h2>
        <h4>G.C.E (O/L) Examination</h4>
        <p class="pb-2">
            Having passed the General Certification of Education (Ordinary Level) examination 
            in six (06) subjects in one sitting with credit passes(C pass) for four (04) subjects 
            including Sinhala/Tamil, English, Mathematics and any other subject.<span class="text-danger">*</span>
        </p>

            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="year" class="form-label">Year</label><span class="text-danger">*</span>
                    <input type="number" class="form-control" id="year" name="year" min="1980" max="2024" placeholder="Select Year" required>
                </div>
                <div class="col-md-6">
                    <label  for="indexNumber" class="form-label">Index Number</label><span class="text-danger">*</span>
                    <input type="text"
                            class="form-control"
                            id="indexNumber"
                            name="indexNumber"
                            maxlength="8"
                            pattern=".{8}"
                            title="Index number must be exactly 8 characters"
                            required>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-bordered">
                    <thead class="table-secondary">
                        <tr>
                            <th>Subject Number</th>
                            <th>Subject</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>01</td>
                            <td><input type="text" class="form-control" value="Sinhala Language & Literature / Tamil Language & Literature" disabled></td>
                            <td>
                                <select class="form-select" name="grade1" required>
                                    <option value="" selected disabled>Choose Grade</option>
                                    <?php foreach ($grades as $grade): ?>
                                        <option value="<?= $grade['Grade'] ?>"><?= $grade['Grade'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>02</td>
                            <td><input type="text" class="form-control" value="English Language" disabled></td>
                            <td>
                                <select class="form-select" name="grade2" required>
                                    <option value="" selected disabled>Choose Grade</option>
                                    <?php foreach ($grades as $grade): ?>
                                        <option value="<?= $grade['Grade'] ?>"><?= $grade['Grade'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>03</td>
                            <td><input type="text" class="form-control" value="Mathematics" disabled></td>
                            <td>
                                <select class="form-select" name="grade3" required>
                                    <option value="" selected disabled>Choose Grade</option>
                                    <?php foreach ($grades as $grade): ?>
                                        <option value="<?= $grade['Grade'] ?>"><?= $grade['Grade'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                        </tr>

                        <?php for ($i = 4; $i <= 6; $i++): ?>
                            <tr>
                                <td><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <select class="form-select" name="subject<?= $i ?>" required>
                                        <option value="" selected disabled>Choose Subject</option>
                                        <?php foreach ($subjects as $subject): ?>
                                            <option value="<?= $subject['OLSubject'] ?>"><?= $subject['OLSubject'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <select class="form-select" name="grade<?= $i ?>" required>
                                        <option value="" selected disabled>Choose Grade</option>
                                        <?php foreach ($grades as $grade): ?>
                                            <option value="<?= $grade['Grade'] ?>"><?= $grade['Grade'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <div class="mb-3">
                <label for="supportingDocument" class="form-label">Upload Supporting Document (File name must be <strong>OL_NIC Number.pdf</strong> (e.g., OL_99*****75V.pdf))<span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="supportingDocument" name="supportingDocument" accept="application/pdf" required>
            </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const subjectSelects = [
        document.querySelector('select[name="subject4"]'),
        document.querySelector('select[name="subject5"]'),
        document.querySelector('select[name="subject6"]')
    ];

    subjectSelects.forEach(select => {
        select.addEventListener("change", () => {
            const selectedValues = subjectSelects.map(s => s.value);
            const duplicates = selectedValues.filter((v, i, a) => v !== "" && a.indexOf(v) !== i);
            
            subjectSelects.forEach(s => s.classList.remove("is-invalid"));

            if (duplicates.length > 0) {
                subjectSelects.forEach(s => {
                    if (duplicates.includes(s.value)) {
                        s.classList.add("is-invalid");
                    }
                });

                alert("Duplicate subjects selected! Please choose different subjects.");
            }
        });
    });
});
</script>

