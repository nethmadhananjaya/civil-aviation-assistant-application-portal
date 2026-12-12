<?php
include('connection.php');

//Fetch A/L subjects
$sql = "SELECT * FROM alsubject";
$result = mysqli_query($con, $sql);
$subjects = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : die("Subject query failed: " . mysqli_error($con));

//Fetch grades
$sql_grades = "SELECT * FROM `grades`";
$result_grades = mysqli_query($con, $sql_grades);
$grades = $result_grades ? mysqli_fetch_all($result_grades, MYSQLI_ASSOC) : die("Grade query failed: " . mysqli_error($con));

mysqli_close($con);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];

    foreach ([1] as $set) {
        if (empty($_POST["year$set"])) $errors[] = "Year for sitting $set is required.";
        if (empty($_POST["indexNumber$set"])) $errors[] = "Index number for sitting $set is required.";

        $selectedSubjects = [];

        for ($i = 1; $i <= 3; $i++) {
            $subjectKey = "subject{$set}_$i";
            $gradeKey = "grade{$set}_$i";

            if (empty($_POST[$subjectKey])) $errors[] = "Subject $i in sitting $set is required.";
            else $selectedSubjects[] = $_POST[$subjectKey];

            if (empty($_POST[$gradeKey])) $errors[] = "Grade $i in sitting $set is required.";
        }

        if (count($selectedSubjects) !== count(array_unique($selectedSubjects))) {
            $errors[] = "Duplicate subjects selected in sitting $set. Each subject must be unique.";
        }

        if ($_FILES["supportingDocument$set"]['error'] == 0) {
            $file = $_FILES["supportingDocument$set"];
            if (!in_array($file['type'], ['application/pdf'])) $errors[] = "Sitting $set: File must be PDF.";
            if ($file['size'] > 2 * 1024 * 1024) $errors[] = "Sitting $set: File must be less than 2MB.";
        } else {
            $errors[] = "Sitting $set: Supporting document is required.";
        }
    }

    if (!empty($_POST["year2"]) || !empty($_POST["indexNumber2"]) || $_FILES["supportingDocument2"]['error'] == 0) {
        $selectedSubjects2 = [];

        for ($i = 1; $i <= 3; $i++) {
            $subjectKey = "subject2_$i";
            $gradeKey = "grade2_$i";

            if (empty($_POST[$subjectKey])) $errors[] = "Subject $i in Final Sitting is required.";
            else $selectedSubjects2[] = $_POST[$subjectKey];

            if (empty($_POST[$gradeKey])) $errors[] = "Grade $i in Final Sitting is required.";
        }

        if (count($selectedSubjects2) !== count(array_unique($selectedSubjects2))) {
            $errors[] = "Duplicate subjects selected in Final Sitting. Each subject must be unique.";
        }

        if ($_FILES["supportingDocument2"]['error'] == 0) {
            $file = $_FILES["supportingDocument2"];
            if (!in_array($file['type'], ['application/pdf'])) $errors[] = "Final Sitting: File must be PDF.";
            if ($file['size'] > 2 * 1024 * 1024) $errors[] = "Final Sitting: File must be less than 2MB.";
        }
    }

    if (empty($errors)) {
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
            <h4>G.C.E (A/L) Examination</h4>
            <p class="pb-2">
                Having passed three subjects (other than the General Paper) 
                in one sitting with credit passes (C pass) for four (04) subjects 
                including Sinhala/Tamil, English, Mathematics and any other subject.<span class="text-danger">*</span></p>

            <?php foreach ([1 => "First", 2 => "Final"] as $sitting => $label): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h4><?= $label ?> Sitting</h4>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="year<?= $sitting ?>" class="form-label">Year</label><span class="text-danger">*</span>
                                <input type="number" class="form-control" id="year<?= $sitting ?>" name="year<?= $sitting ?>" min="1980" max="<?= date('Y') ?>" <?= $sitting == 1 ? 'required' : '' ?>>
                            </div>
                            <div class="col-md-6">
                                <label for="indexNumber<?= $sitting ?>" class="form-label">Index Number</label><span class="text-danger">*</span>
                                <input type="text"
                                        class="form-control"
                                        id="indexNumber<?= $sitting ?>"
                                        name="indexNumber<?= $sitting ?>"
                                        maxlength="8"
                                        pattern=".{8}"
                                        title="Index number must be exactly 8 characters"
                                        <?= $sitting == 1 ? 'required' : '' ?>>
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
                                    <?php for ($i = 1; $i <= 3; $i++): ?>
                                        <tr>
                                            <td><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></td>
                                            <td>
                                                <select class="form-select al-subject-select-<?= $sitting ?>" name="subject<?= $sitting ?>_<?= $i ?>" <?= $sitting == 1 ? 'required' : '' ?>>
                                                    <option value="" selected disabled>Choose Subject</option>
                                                    <?php foreach ($subjects as $subject): ?>
                                                        <option value="<?= $subject['ALSubject'] ?>"><?= $subject['ALSubject'] ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select" name="grade<?= $sitting ?>_<?= $i ?>" <?= $sitting == 1 ? 'required' : '' ?>>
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
                            <label for="supportingDocument<?= $sitting ?>" class="form-label">
                                Upload Supporting Document (File name must be <strong>AL_<?= $label ?>_NIC Number.pdf</strong> 
                                (e.g., AL_<?= $label ?>_99*****75V.pdf))<span class="text-danger">*</span>
                            </label>
                        <input type="file" class="form-control"
                                id="supportingDocument<?= $sitting ?>"
                                name="supportingDocument<?= $sitting ?>"
                                accept="application/pdf"
                        <?= $sitting == 1 ? 'required' : '' ?>>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>


<!--Prevent duplicate subject selection-->
<script>
document.addEventListener("DOMContentLoaded", function () {
    [1, 2].forEach(sitting => {
        const selects = document.querySelectorAll(`.al-subject-select-${sitting}`);

        selects.forEach(select => {
            select.addEventListener("change", () => {
                const selectedValues = Array.from(selects).map(s => s.value);
                const duplicates = selectedValues.filter((v, i, a) => v && a.indexOf(v) !== i);

                selects.forEach(s => s.classList.remove("is-invalid"));

                if (duplicates.length > 0) {
                    selects.forEach(s => {
                        if (duplicates.includes(s.value)) {
                            s.classList.add("is-invalid");
                        }
                    });
                    alert(`Duplicate subjects selected in ${sitting === 1 ? 'First' : 'Final'} Sitting. Please choose different subjects.`);
                }
            });
        });
    });
});
</script>
