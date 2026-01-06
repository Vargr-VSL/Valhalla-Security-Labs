<?php 
    $title = "Command Deck";
    $description = "Valhalla Security Labs: PhD-led Cybersecurity Consulting Agency. We specialize in offensive operations, infrastructure hardening, and elite vulnerability research.";
    include('header.php'); 
?>

<main class="container-fluid px-4 py-5">
    <div class="row g-4">
        
        <aside class="col-lg-3">
            <div class="viking-card p-4 h-100">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-shield-halved fa-5x text-danger mb-3"></i>
                    <h2 class="h4">OPERATOR: VARGR</h2>
                    <p class="hacker-font text-success small">PHD.CS | OSCP | CISSP</p>
                </div>
                
                <hr class="border-secondary">
                
                <h5 class="viking-font text-danger mb-3"><i class="fa-solid fa-skull me-2"></i> AGENCY PROFILE</h5>
                <p class="small">
                    <strong>Valhalla Security Labs</strong> is an elite cybersecurity consulting agency. 
                    We leverage doctoral-level research and battle-hardened offensive tactics to dismantle threats 
                    before they reach your gates.
                </p>
                
                <ul class="list-unstyled mt-4 hacker-font">
                    <li class="mb-2"><i class="fa-solid fa-check-double text-danger me-2"></i> PEN-TESTING</li>
                    <li class="mb-2"><i class="fa-solid fa-check-double text-danger me-2"></i> BUG BOUNTY OPS</li>
                    <li class="mb-2"><i class="fa-solid fa-check-double text-danger me-2"></i> INFRA HARDENING</li>
                    <li class="mb-2"><i class="fa-solid fa-check-double text-danger me-2"></i> THREAT MODELING</li>
                </ul>
            </div>
        </aside>

        <section class="col-lg-6">

                    <div class="mt-5">
                        <h1 class="display-5 text-uppercase">Valhalla <span class="text-white">Is Calling</span></h1>
                        <p class="lead mt-3">Advanced Adversarial Simulation & Strategic Defense.</p>
                        <p class="text-secondary">
                            In the digital age, a static defense is a slow death. We employ "Viking" methodology: 
                            high-speed, high-impact offensive maneuvers designed to find weaknesses in your 
                            architecture and reinforce them with titanium.
                        </p>        
            <div class="viking-card p-0 h-100 overflow-hidden" style="border-top: 3px solid var(--matrix-green);">
                <div class="bg-dark p-2 border-bottom border-secondary d-flex justify-content-between align-items-center">
                    <span class="hacker-font small text-success px-2"><i class="fa-solid fa-terminal me-2"></i> TACTICAL_FEED.LOG</span>
                    <div>
                        <span class="badge bg-danger">LIVE</span>
                        <span class="badge bg-dark border border-secondary ms-1">ENC: AES-256</span>
                    </div>
                </div>
                
                
                <div class="p-4 bg-black terminal-window" style="min-height: 400px;">
                    <div id="terminal-welcome" class="hacker-font text-success mb-4" style="font-size: 1.2rem;"></div>
                        
                        <div class="mt-4">
                            <button class="btn-valhalla me-3" onclick="Valhalla.loadModule('contact', 'terminal-welcome')">ENGAGE AGENCY</button>
                            <button class="btn btn-outline-secondary rounded-0" onclick="Valhalla.loadModule('services', 'terminal-welcome')">VIEW SERVICES</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <aside class="col-lg-3">
            <div class="viking-card p-4 h-100">
                <h5 class="viking-font text-danger mb-4"><i class="fa-solid fa-bolt me-2"></i> BIOMETRIC STATUS</h5>
                
                <div class="mb-4">
                    <label class="hacker-font small text-success">OPERATOR HEART RATE</label>
                    <div class="d-flex align-items-end">
                        <span id="sys-heart-rate" class="display-6 text-danger fw-bold">127 BPM</span>
                        <span class="ms-2 mb-2 text-success small pb-1">/ Sedentary</span>
                    </div>
                    <div class="progress bg-dark" style="height: 5px;">
                        <div class="progress-bar bg-danger" style="width: 85%"></div>
                    </div>
                </div>

                <hr class="border-secondary">

                <h5 class="viking-font text-white mb-3 mt-4"><i class="fa-solid fa-crosshairs me-2"></i> CURRENT TARGETS</h5>
                <div class="target-intel small hacker-font">
                    <div class="p-2 mb-2 bg-dark border-start border-danger">
                        <span class="text-danger">[REDACTED]</span>.gov<br>
                        <span class="text-muted">RECON: 88%</span>
                    </div>
                    <div class="p-2 mb-2 bg-dark border-start border-danger">
                        <span class="text-danger">[REDACTED]</span>.com<br>
                        <span class="text-muted">VULN: CVE-2024-XXXX</span>
                    </div>
                </div>

                <div class="mt-5 p-3 border border-danger text-center bg-danger bg-opacity-10">
                    <h6 class="viking-font mb-0 glitch-text">SHIELD WALL ACTIVE</h6>
                </div>
            </div>
        </aside>

    </div>
</main>

<?php include('footer.php'); ?>