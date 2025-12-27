<?php
include '../layout/header.php';
?>
<main class="account-wrapper">
    <?php include 'sidebar.php'?>
    <section class="account-content">
        <div class="profile-card">
            <div class="edit-icon" onclick="enableEdit()">✏️</div>
            <div class="profile-header"></div>
            <img src="../assets/profile.jpg" class="profile-img">
            <div class="profile-body">
                <h2>Vishal Gond</h2>
                <form id="profileForm">
                    <div class="field">
                        <label>Full Name</label>
                        <input type="text" value="Vishal Gond" disabled>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" value="example@email.com" disabled>
                    </div>
                    <div class="field">
                        <label>Mobile</label>
                        <input type="text" value="9876543210" disabled>
                    </div>
                    <button class="save-btn" id="saveBtn">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </section>
</main>
<script>
function enableEdit(){
    document.querySelectorAll('#profileForm input').forEach(input=>{
        input.disabled = false;
    });
    document.getElementById('saveBtn').style.display = 'block';
}
</script>
<?php
include '../layout/footer.php';
?>
