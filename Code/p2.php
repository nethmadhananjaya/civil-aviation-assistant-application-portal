<div class="card mb-3">
    <div class="card-body">
        <!--Language Proficiency-->
        <h3 class="mb-4">Language Proficiency</h3>

        <div class="row">
            <!--Sinhala-->
            <div class="col-md-3">
                <h5>Sinhala</h5>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="sinhalaReading" name="sinhalaReading" value="Yes"> <label class="form-check-label" for="sinhalaReading">Reading</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="sinhalaWriting" name="sinhalaWriting" value="Yes"> <label class="form-check-label" for="sinhalaWriting">Writing</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="sinhalaSpeaking" name="sinhalaSpeaking" value="Yes"> <label class="form-check-label" for="sinhalaSpeaking">Speaking</label></div>
            </div>

            <!--English-->
            <div class="col-md-3">
                <h5>English</h5>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="englishReading" name="englishReading" value="Yes"> <label class="form-check-label" for="englishReading">Reading</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="englishWriting" name="englishWriting" value="Yes"> <label class="form-check-label" for="englishWriting">Writing</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="englishSpeaking" name="englishSpeaking" value="Yes"> <label class="form-check-label" for="englishSpeaking">Speaking</label></div>
            </div>

            <!--Tamil-->
            <div class="col-md-3">
                <h5>Tamil</h5>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="tamilReading" name="tamilReading" value="Yes"> <label class="form-check-label" for="tamilReading">Reading</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="tamilWriting" name="tamilWriting" value="Yes"> <label class="form-check-label" for="tamilWriting">Writing</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="tamilSpeaking" name="tamilSpeaking" value="Yes"> <label class="form-check-label" for="tamilSpeaking">Speaking</label></div>
            </div>

            <!--Other-->
            <div class="col-md-3">
                <h5>Other</h5>
                <input type="text" class="form-control mb-2" id="otherLanguage" name="otherLanguage" placeholder="Language">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="otherReading" name="otherReading" value="Yes"> <label class="form-check-label" for="otherReading">Reading</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="otherWriting" name="otherWriting" value="Yes"> <label class="form-check-label" for="otherWriting">Writing</label></div>
                <div class="form-check"><input class="form-check-input" type="checkbox" id="otherSpeaking" name="otherSpeaking" value="Yes"> <label class="form-check-label" for="otherSpeaking">Speaking</label></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <!--Additional Information-->
        <h3 class="mb-4">Additional Information</h3>

        <!--Citizenship-->
        <div class="mb-4">
            <label class="form-label">Are you a citizen of Sri Lanka?<span class="text-danger">*</span></label><br>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="citizenYes" name="citizen" value="Yes" required>
                <label class="form-check-label" for="citizenYes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="citizenNo" name="citizen" value="No">
                <label class="form-check-label" for="citizenNo">No</label>
            </div>
        </div>
        

        <!-- Work Authorization (Optional) -->
        <div class="mb-4" id="workAuthGroup">
            <label class="form-label">If no, are you authorized to work in Sri Lanka?</label><br>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="workYes" name="work_authorized" value="1">
                <label class="form-check-label" for="workYes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="workNo" name="work_authorized" value="0">
                <label class="form-check-label" for="workNo">No</label>
            </div>
        </div>


        <!--Previous Employment-->
        <div class="mb-4">
            <label class="form-label">Had you been employed earlier?<span class="text-danger">*</span></label><br>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="employedYes" name="employedBefore" value="Yes" required onchange="toggleEmploymentField()">
                <label class="form-check-label" for="employedYes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="employedNo" name="employedBefore" value="No" onchange="toggleEmploymentField()">
                <label class="form-check-label" for="employedNo">No</label>
            </div>
            <br><label for="employmentDetails" class="form-label mt-2">If so, when and where?<span class="text-danger">*</span></label>
            <textarea class="form-control" id="employmentDetails" name="employmentDetails" placeholder="If so, when and where?" rows="2"></textarea>
        </div>

        <!--Criminal Conviction-->
        <div class="mb-3">
            <label class="form-label">Have you ever been convicted of a crime?<span class="text-danger">*</span></label><br>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="crimeYes" name="crimeConvicted" value="Yes" required onchange="toggleCrimeField()">
                <label class="form-check-label" for="crimeYes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
                <input type="radio" class="form-check-input" id="crimeNo" name="crimeConvicted" value="No" onchange="toggleCrimeField()">
                <label class="form-check-label" for="crimeNo">No</label>
            </div>
            <br><label for="crimeDetails" class="form-label mt-2">If yes, explain<span class="text-danger">*</span></label>
            <textarea class="form-control" id="crimeDetails" name="crimeDetails" placeholder="If yes, explain" rows="2"></textarea>
        </div>
    </div>
</div>

<script>
    function toggleEmploymentField() {
        const employedYes = document.getElementById("employedYes").checked;
        document.getElementById("employmentDetails").required = employedYes;
    }

    function toggleCrimeField() {
        const crimeYes = document.getElementById("crimeYes").checked;
        document.getElementById("crimeDetails").required = crimeYes;
    }

    document.addEventListener("DOMContentLoaded", () => {
        ["employedYes", "employedNo", "crimeYes", "crimeNo"].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener("change", () => {
                    toggleEmploymentField();
                    toggleCrimeField();
                });
            }
        });

        toggleEmploymentField();
        toggleCrimeField();
    });
</script>
