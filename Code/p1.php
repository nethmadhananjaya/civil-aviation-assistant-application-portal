<div class="card">
    <div class="card-body">
        <!--Marital Status & Name-->
        <div class="row mb-3">
            <div class="col-md-2">
                <label for="maritalStatus" class="form-label">Marital Status</label><span class="text-danger">*</span>
                <select class="form-select" id="maritalStatus" name="maritalStatus" required>
                    <option value="" disabled selected>Choose</option>
                    <option value="Mr">Mr</option>
                    <option value="Mrs">Mrs</option>
                    <option value="Miss">Miss</option>
                    <option value="Ms">Ms</option>
                </select>
            </div>
            <div class="col-md-5">
                <label for="fullName" class="form-label">Full Name</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="fullName" name="fullName" maxlength="255" required pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
            </div>
            <div class="col-md-5">
                <label for="initialsName" class="form-label">Name with Initials</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="initialsName" name="initialsName" maxlength="255" required>
            </div>
        </div>

        <!--DOB, Sex, Social Status-->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="dob" class="form-label">Date of Birth</label><span class="text-danger">*</span>
                <input type="date" class="form-control" id="dob" name="dob" required>
            </div>
            <div class="col-md-4">
                <label class="form-label d-block">Sex<span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="male" name="sex" value="Male" required>
                    <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="female" name="sex" value="Female">
                    <label class="form-check-label" for="female">Female</label>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label d-block">Social Status<span class="text-danger">*</span></label>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="single" name="status" value="Single" required>
                    <label class="form-check-label" for="single">Single</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="married" name="status" value="Married">
                    <label class="form-check-label" for="married">Married</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="radio" class="form-check-input" id="divorced" name="status" value="Divorced">
                    <label class="form-check-label" for="divorced">Divorced</label>
                </div>
            </div>
        </div>

        <!--Address-->
        <div class="row mb-3">
            <div class="col">
                <label for="address" class="form-label">Permanent Residence</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
        </div>

        <!--City & Division-->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="city" class="form-label">City</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="city" name="city" required>
            </div>
            <div class="col-md-6">
                <label for="gramaSeva" class="form-label">Grama Seva Division</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="gramaSeva" name="gramaSeva" required>
            </div>
        </div>

        <!--Electorate & District-->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="electorate" class="form-label">Electorate</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="electorate" name="electorate" required>
            </div>
            <div class="col-md-6">
                <label for="district" class="form-label">District</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="district" name="district" required>
            </div>
        </div>

        <!--Contact Info-->
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="phone" class="form-label">Landline</label>
                <input type="text" class="form-control" id="phone" name="phone" pattern="[0-9]{10}" title="10-digit number">
            </div>
            <div class="col-md-4">
                <label for="mobile" class="form-label">Mobile</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="mobile" name="mobile" required pattern="^(0\d{9}|\+94\d{9})$" title="Enter a valid number starting with 0 or +94 and followed by 9 digits">

            </div>
            <div class="col-md-4">
                <label for="email" class="form-label">E-mail Address</label><span class="text-danger">*</span>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>

        <!--NIC & Passport-->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nic" class="form-label">NIC</label><span class="text-danger">*</span>
                <input type="text" class="form-control" id="nic" name="nic" required pattern="[0-9]{9}[vVxX]|[0-9]{12}" title="Valid NIC format">
            </div>
            <div class="col-md-6">
                <label for="nicFile" class="form-label">Upload NIC (File name must be <strong>NIC_NIC Number.pdf</strong> (e.g., NIC_99*****75V.pdf))</label><span class="text-danger">*</span>
                <input type="file" class="form-control" id="nicFile" name="nicFile" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="passport" class="form-label">Passport Number</label>
                <input type="text" class="form-control" id="passport" name="passport" pattern="^[A-Z0-9]{6,9}$" maxlength="9"
                title="Passport must be 6 to 9 alphanumeric characters (e.g., N1234567, 123456789, C01X00T28)">
            </div>
        </div>
        
    </div>
</div>
