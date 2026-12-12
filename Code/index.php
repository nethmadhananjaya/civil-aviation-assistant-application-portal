<!DOCTYPE html>
<html>
<head>
    <title>Applicant's General Information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        body, html {
            height: 100%;
            background-color: var(--bs-primary-bg-subtle);
            color: white;
        }
        .card {
            background-color: #ffffff;
            color: black;
        }
        textarea, input[type="file"], button, select, input[type="text"], input[type="email"], input[type="date"], input[type="number"], input[type="tel"] {
            color: black;
        }
        .tab {
            display: none;
        }
        .step.active {
            background-color: #0d6efd;
        }
    </style>
</head>

<body>

<!--Multi-step form-->
<form method="POST" enctype="multipart/form-data" action="submit.php" id="regForm">
<div class="container py-3">

    <div class="card mb-3">
        <div class="card-body d-flex align-items-center justify-content-center">
            <img src="images/logo.png" alt="Logo" width="85" class="me-3">
            <h2 class="mb-0">CIVIL AVIATION AUTHORITY OF SRI LANKA</h2>
        </div>
    </div>

    <!--Form Tabs-->
    <div class="card">
        <div class="card-body">

            <div class="tab"><?php include_once 'p1.php'; ?></div>
            <div class="tab"><?php include_once 'p2.php'; ?></div>
            <div class="tab"><?php include_once 'p3.php'; ?></div>
            <div class="tab"><?php include_once 'p4.php'; ?></div>
            <div class="tab"><?php include_once 'p5.php'; ?></div>
            <div class="tab"><?php include_once 'p6.php'; ?></div>
            <div class="tab"><?php include_once 'p7.php'; ?></div>
            <div class="tab"><?php include_once 'p8.php'; ?></div>

            <!--Hidden Tab-->
            <div class="tab" id="hiddenTab" style="display:none;">
                <h4>This is a hidden tab.</h4>
                <p>You can show this using JavaScript conditionally.</p>
            </div>

            <!--Navigation & Clear Buttons-->
            <div class="d-flex justify-content-end mt-4">
                <button type="button" id="prevBtn" class="btn btn-secondary me-2" onclick="nextPrev(-1)">Previous</button>
                <button type="button" id="clearBtn" class="btn btn-outline-danger me-2" onclick="clearCurrentTab()">Clear</button>
                <button type="button" id="nextBtn" class="btn btn-primary" onclick="nextPrev(1)">Next</button>
            </div>

            <!--Step Progress Indicators-->
            <div class="text-center mt-4">
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
                <span class="step"></span>
            </div>

        </div>
    </div>
</div>
</form>

<!--Form Navigation-->
<script>
    let currentTab = 0;

    document.addEventListener("DOMContentLoaded", function () {
        showTab(currentTab);
    });

    function showTab(n) {
        const tabs = document.getElementsByClassName("tab");
        tabs[n].style.display = "block";

        document.getElementById("prevBtn").style.display = (n === 0) ? "none" : "inline-block";

        //Update Next button label and style on last tab
        const nextBtn = document.getElementById("nextBtn");
        if (n === tabs.length - 1 || tabs[n + 1]?.id === "hiddenTab") {
            nextBtn.innerHTML = "Submit";
            nextBtn.classList.remove("btn-primary");
            nextBtn.classList.add("btn-success");
        } else {
            nextBtn.innerHTML = "Next";
            nextBtn.classList.remove("btn-success");
            nextBtn.classList.add("btn-primary");
        }

        //Hide clear button on specific tabs(tab 3 and 8)
        document.getElementById("clearBtn").style.display = (n === 7 || n === 2) ? "none" : "inline-block";

        fixStepIndicator(n);
    }

    function nextPrev(n) {
        const tabs = document.getElementsByClassName("tab");

        //Validate current tab before moving forward
        if (n === 1 && !validateForm()) {
            return false;
        }

        tabs[currentTab].style.display = "none";
        currentTab += n;

        if (currentTab >= tabs.length || (tabs[currentTab]?.id === "hiddenTab" && n === 1)) {
            document.getElementById("regForm").submit();
            return;
        }

        showTab(currentTab);
    }

    //Form validation
    function validateForm() {
        const tabs = document.getElementsByClassName("tab");
        const inputs = tabs[currentTab].querySelectorAll("input, select, textarea");
        let valid = true;
        const radioGroups = {};

        inputs.forEach(input => {
            if (input.type === "radio") {
                if (!radioGroups[input.name]) radioGroups[input.name] = [];
                radioGroups[input.name].push(input);
            } else {
                if (!input.checkValidity()) {
                    input.classList.add("is-invalid");
                    valid = false;
                } else {
                    input.classList.remove("is-invalid");
                }
            }
        });

        //Skip validation from some radio groups
        const optionalRadioGroups = ['work_authorized', 'contactReference1', 'contactReference2'];

        for (const groupName in radioGroups) {
            if (optionalRadioGroups.includes(groupName)) continue;

            const group = radioGroups[groupName];
            const oneChecked = group.some(input => input.checked);

            if (!oneChecked) {
                group.forEach(input => input.classList.add("is-invalid"));
                valid = false;
            } else {
                group.forEach(input => input.classList.remove("is-invalid"));
            }
        }

        return valid;
    }

    //Real-time validation feedback
    document.addEventListener("DOMContentLoaded", () => {
        const allInputs = document.querySelectorAll("input, select, textarea");

        allInputs.forEach(input => {
            input.addEventListener("input", () => {
                if (input.type === "radio") {
                    const group = document.querySelectorAll(`input[name="${input.name}"]`);
                    group.forEach(radio => {
                        if (radio.checkValidity()) radio.classList.remove("is-invalid");
                    });
                } else {
                    if (input.checkValidity()) {
                        input.classList.remove("is-invalid");
                    }
                }
            });

            input.addEventListener("change", () => {
                if (input.type === "radio") {
                    const group = document.querySelectorAll(`input[name="${input.name}"]`);
                    group.forEach(radio => {
                        if (radio.checkValidity()) radio.classList.remove("is-invalid");
                    });
                } else {
                    if (input.checkValidity()) {
                        input.classList.remove("is-invalid");
                    }
                }
            });
        });
    });

    //Clear inputs on current tab
    function clearCurrentTab() {
        if (!confirm("Are you sure you want to clear all fields on this page?")) {
            return;
        }

        const tabs = document.getElementsByClassName("tab");
        const current = tabs[currentTab];
        const inputs = current.querySelectorAll("input, select, textarea");

        inputs.forEach(input => {
            if (input.type === "radio" || input.type === "checkbox") {
                input.checked = false;
            } else if (input.type === "file") {
                input.value = null;
            } else {
                input.value = '';
            }
            input.classList.remove("is-invalid");
        });
    }
</script>

</body>
</html>