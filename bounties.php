<?php 
    $title = "Bounty Operations";
    include('header.php'); 
?>

<main class="container py-5">
    <div class="row mb-5">
        <div class="col-lg-12 text-center">
            <h1 class="viking-font display-3 text-danger glitch-text">THE KILL LEDGER</h1>
            <p class="hacker-font text-success">>> ACTIVE MANHUNT // MULTI-PLATFORM SYNDICATE</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <h3 class="viking-font text-white mb-4 border-bottom border-danger pb-2">
                <i class="fa-solid fa-h text-danger me-2"></i> HACKERONE_TARGETS
            </h3>

            <div class="viking-card p-4 mb-3 border-start border-danger border-4">
                <div class="d-flex justify-content-between">
                    <h5 class="hacker-font text-white">Grammarly CTF Challenge</h5>
                    <span class="text-danger hacker-font">$100,000</span>
                </div>
                <p class="small text-info mt-2">OBJ: SQLi // RCE // IDOR</p>
                <p class="small text-success">
                    Executing deep-stack exploitation to neutralize security guardrails. 
                    Targeting full database takeover and remote execution.
                </p>
                <div class="progress bg-dark" style="height: 2px;">
                    <div class="progress-bar bg-danger" style="width: 65%"></div>
                </div>
            </div>

            <div class="viking-card p-4 mb-3 border-start border-danger border-4">
                <div class="d-flex justify-content-between">
                    <h5 class="hacker-font text-white">DoorDash BBP</h5>
                    <span class="text-danger hacker-font">$12,000</span>
                </div>
                <p class="small text-info mt-2">OBJ: SQLi // IDOR // BYPASS</p>
                <p class="small text-success">
                    Generating advanced payloads to bypass WAF and exploit logic flaws in delivery routing 
                    and payment processing endpoints.
                </p>
            </div>

            <div class="viking-card p-4 mb-3 border-start border-danger border-4">
                <div class="d-flex justify-content-between">
                    <h5 class="hacker-font text-white">SnapChat Inc.</h5>
                    <span class="text-danger hacker-font">$35,000</span>
                </div>
                <p class="small text-info mt-2">OBJ: SQLi // IDOR // DB_EXTRACT</p>
                <p class="small text-success">
                    Investigating API endpoints for object-level authorization failures. 
                    Mapping database schemas for user data exfiltration testing.
                </p>
            </div>
        </div>

        <div class="col-lg-6">
            <h3 class="viking-font text-white mb-4 border-bottom border-warning pb-2">
                <i class="fa-solid fa-b text-warning me-2"></i> BUGCROWD_TARGETS
            </h3>

            <div class="viking-card p-4 mb-3 border-start border-warning border-4">
                <div class="d-flex justify-content-between">
                    <h5 class="hacker-font text-white">CashApp / Block</h5>
                    <span class="text-warning hacker-font">$18,000</span>
                </div>
                <p class="small text-info mt-2">OBJ: APK_RE // API_MANIPULATION</p>
                <p class="small text-success">
                    Decompiling Android binaries to extract hardcoded tokens. 
                    Testing fintech API endpoints for transaction logic manipulation.
                </p>
            </div>

            <div class="viking-card p-4 mb-3 border-start border-warning border-4">
                <div class="d-flex justify-content-between">
                    <h5 class="hacker-font text-white">Pinterest Operations</h5>
                    <span class="text-warning hacker-font">$25,000</span>
                </div>
                <p class="small text-info mt-2">OBJ: SQLi // IDOR // RCE</p>
                <p class="small text-success">
                    Heavily testing skill-sets against image-processing backends for 
                    remote code execution via metadata manipulation.
                </p>
            </div>

            <div class="viking-card p-4 mb-3 border-start border-warning border-4">
                <div class="d-flex justify-content-between">
                    <h5 class="hacker-font text-white">Entain Global</h5>
                    <span class="text-warning hacker-font">$5,000</span>
                </div>
                <p class="small text-info mt-2">OBJ: API_TOKEN_LEAK // WEB_MOBILE</p>
                <p class="small text-success">
                    Dual-platform reconnaissance (Web/Android). Scanning for leaked 
                    OAuth tokens and unsecured developer endpoints.
                </p>
            </div>
        </div>
    </div>
</main>

<?php include('footer.php'); ?>