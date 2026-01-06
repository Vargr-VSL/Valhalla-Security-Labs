<div class="animate__animated animate__fadeIn">
    <h3 class="viking-font text-success mb-4"><i class="fa-solid fa-satellite-dish me-2"></i> ESTABLISH SECURE UPLINK</h3>
    <p class="hacker-font small text-secondary">>> WARNING: DATA IS SCRUBBED AND SANITIZED BEFORE UPLINK.</p>
    
    <form id="contact-form" class="mt-3">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="hacker-font small text-danger">TARGET_NAME</label>
                <input type="text" name="target_name" id="target_name" class="form-control bg-black border-success text-success rounded-0" placeholder="Identity..." required>
            </div>
            <div class="col-md-6">
                <label class="hacker-font small text-danger">RETURN_SIGNAL (EMAIL)</label>
                <input type="email" name="return_signal" id="return_signal" class="form-control bg-black border-success text-success rounded-0" placeholder="Uplink Address..." required>
            </div>
            <div class="col-lg-12">
                <label class="hacker-font small text-danger">TRANSMISSION_DATA</label>
                <textarea name="transmission_data" id="transmission_data" class="form-control bg-black border-success text-success rounded-0" rows="4" placeholder="Briefing details..." required></textarea>
            </div>
            <div class="col-lg-12 text-end">
                <button type="submit" class="btn-valhalla mt-2" id="submit-btn">INITIATE SEND</button>
            </div>
        </div>
    </form>
    
    <div id="form-status" class="mt-3 hacker-font small" style="min-height: 24px;"></div>
    <button class="btn btn-sm btn-outline-secondary mt-3" onclick="location.reload()">[ ABORT MISSION ]</button>
</div>

<script>
document.getElementById('contact-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const status = document.getElementById('form-status');
    const btn = document.getElementById('submit-btn');
    
    // UI Feedback
    btn.disabled = true;
    status.innerHTML = '<span class="text-warning">>> SCANNING PAYLOAD FOR MALWARE...</span>';
    
    const formData = new FormData(this);

    try {
        // Adding artificial "processing" delay for the hacker vibe
        await new Promise(resolve => setTimeout(resolve, 1200));
        status.innerHTML = '<span class="text-info">>> ENCRYPTING TRANSMISSION...</span>';
        
        const response = await fetch('modules/process-uplink.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
            status.innerHTML = `<span class="text-success">${result.message}</span>`;
            this.reset();
        } else {
            status.innerHTML = `<span class="text-danger">${result.message}</span>`;
        }
    } catch (error) {
        status.innerHTML = '<span class="text-danger">!! CRITICAL_ERROR: UPLINK_TIMEOUT</span>';
    } finally {
        btn.disabled = false;
    }
});
</script>