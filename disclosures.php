<?php 
    $title = "Responsible Disclosure | Rules of Engagement";
    include('header.php'); 
?>

<main class="container py-5">
    <div class="row mb-5 animate__animated animate__fadeIn">
        <div class="col-lg-12">
            <h1 class="viking-font text-white border-bottom border-secondary pb-3">RESPONSIBLE <span class="text-danger">DISCLOSURE</span></h1>
            <p class="hacker-font text-success">>> PROTOCOL: ETHICAL_GUIDELINES // LEGAL_SAFE_HARBOR</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="viking-card p-4 mb-4">
                <h3 class="viking-font text-danger mb-3">THE CODE OF CONDUCT</h3>
                <p class="text-secondary">Valhalla Security Labs operates under a strict "White-Hat" methodology for all public-facing entities. Our goal is the fortification of the digital realm, not its destruction.</p>
                
                <div class="hacker-font small mt-4">
                    <div class="p-3 mb-2 bg-dark border-start border-success">
                        <span class="text-success">[01] DO NO HARM:</span> We do not alter or delete user data.
                    </div>
                    <div class="p-3 mb-2 bg-dark border-start border-success">
                        <span class="text-success">[02] PRIVACY FIRST:</span> If sensitive data is accessed, we stop immediately and report.
                    </div>
                    <div class="p-3 mb-2 bg-dark border-start border-success">
                        <span class="text-success">[03] NO EXTORTION:</span> We never demand payment in exchange for withholding vulnerability data.
                    </div>
                </div>
            </div>

            <div class="viking-card p-4">
                <h3 class="viking-font text-white mb-4">DISCLOSURE TIMELINE</h3>
                <div class="position-relative ps-4 border-start border-danger">
                    <div class="mb-4">
                        <span class="badge bg-danger position-absolute start-0 translate-middle-x" style="width:12px; height:12px; border-radius:50%; margin-left:-1px;"></span>
                        <h6 class="hacker-font text-danger">T+0: DISCOVERY & VERIFICATION</h6>
                        <p class="small text-success">Vulnerability is identified, triaged, and documented with a Proof-of-Concept (PoC).</p>
                    </div>
                    <div class="mb-4">
                        <span class="badge bg-danger position-absolute start-0 translate-middle-x" style="width:12px; height:12px; border-radius:50%; margin-left:-1px;"></span>
                        <h6 class="hacker-font text-danger">T+24H: INITIAL NOTIFICATION</h6>
                        <p class="small text-success">Direct contact is established via security@ or official bug bounty platforms.</p>
                    </div>
                    <div class="mb-0">
                        <span class="badge bg-danger position-absolute start-0 translate-middle-x" style="width:12px; height:12px; border-radius:50%; margin-left:-1px;"></span>
                        <h6 class="hacker-font text-danger">T+90D: PUBLIC DISCLOSURE</h6>
                        <p class="small text-success">Following the industry standard, full details are released 90 days after notification unless a patch is deployed earlier.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="viking-card p-4 mb-4 border-danger">
                <h5 class="viking-font text-white mb-3">SAFE HARBOR</h5>
                <p class="small text-secondary">
                    We expect that any organization we investigate in good faith will provide "Safe Harbor," 
                    waiving legal action in exchange for our detailed security intelligence.
                </p>
            </div>

            <div class="mt-4 p-3 border border-secondary text-center">
                <p class="hacker-font text-success x-small mb-0">LEGAL_DEPT: <span class="text-danger">VALHALLA_LEGAL_01</span></p>
            </div>
        </div>
    </div>
</main>

<?php include('footer.php'); ?>