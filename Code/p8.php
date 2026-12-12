<div class="card mb-4">
    <div class="card-body">
        <h2 class="mb-3">Disclaimer</h2>

        <div class="mb-4">
            <p>
                If this application leads to employment of me as a Civil Aviation Assistant in the Civil Aviation Authority of Sri Lanka, I 
                understand that false or misleading information in my application or interview may result in my dismissal without prior notice 
                and any compensation whatsoever, in addition to possible litigation process involving false declaration to a State Institution.
            </p>
        </div>

        <div class="form-check mb-4 d-flex align-items-center">
            <input class="form-check-input me-2" type="checkbox" id="certifyCheckbox" required>
            <label class="form-check-label me-auto" for="certifyCheckbox">
                <strong>I agree to the statement above</strong><span class="text-danger">*</span>
            </label>
            <label for="date" class="form-label me-2 mb-0">
                <strong>Date <span class="text-danger">*</span></strong>
            </label>
            <input type="date" class="form-control w-auto" id="date" name="date" readonly required>
        </div>

    </div>
</div>

<script>
    //Set today's date as default
    window.addEventListener('DOMContentLoaded', () => {
        const dateInput = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        dateInput.value = today;
    });
</script>
