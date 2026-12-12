<div class="card mb-4">
    <div class="card-body">
        <h2 class="mb-2">References</h2>
        <p>Please provide details for three professional references<span class="text-danger">*</span></p>

        <?php for ($i = 1; $i <= 3; $i++): ?>
            <div class="card mt-3">
                <h5 class="pt-2 px-3">Reference 0<?= $i ?></h5>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="name<?= $i ?>" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name<?= $i ?>" name="name<?= $i ?>" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email<?= $i ?>" class="form-label">E-mail <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email<?= $i ?>" name="email<?= $i ?>" placeholder="E-mail" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="company<?= $i ?>" class="form-label">Company <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="company<?= $i ?>" name="company<?= $i ?>" placeholder="Company" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone<?= $i ?>" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel"
                                    class="form-control"
                                    id="phone<?= $i ?>"
                                    name="phone<?= $i ?>"
                                    placeholder="Phone"
                                    required
                                    pattern="^(0\d{9}|\+94\d{9})$"
                                    title="Phone number must start with 0 or +94 followed by exactly 9 digits">
                        </div>   
                    </div>

                    <div class="mb-3">
                        <label for="address<?= $i ?>" class="form-label">Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address<?= $i ?>" name="address<?= $i ?>" rows="2" placeholder="Address" required></textarea>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>
