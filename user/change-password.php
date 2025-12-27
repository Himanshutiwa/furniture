<?php
include '../layout/header.php';
?>
<main class="account-wrapper">
    <?php include 'sidebar.php'?>
    <section class="account-content">
        <div class="profile-card">
            <div class="profile-body">
                <h2>Change Password</h2>
                <form id="profileForm">
                    <div class="field">
                        <label>New Password</label>
                        <input type="password">
                    </div>
                    <div class="field">
                        <label>Confirm Password</label>
                        <input type="password">
                    </div>
                    <button style="display:block" class="save-btn" id="saveBtn">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php
include '../layout/footer.php';
?>
