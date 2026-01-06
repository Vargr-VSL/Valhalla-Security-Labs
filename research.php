<?php 
    $title = "Research & Intel";
    include('header.php'); 
?>

<main class="container py-5">
    <div class="row mb-5 animate__animated animate__fadeInDown">
        <div class="col-lg-8">
            <h1 class="viking-font text-danger border-bottom border-danger pb-2">VULNERABILITY INTELLIGENCE</h1>
            <p class="hacker-font text-success">>> STATUS: SOURCE_INTEL_ACTIVE // CLEARANCE_LEVEL: TOP_SECRET</p>
            <p class="lead text-secondary">
                Our research team (led by Vargr, Ph.D.) actively hunts for systemic weaknesses in emerging technologies. 
                Below are brief summaries of our current findings. Full technical briefs are available to vetted partners only.
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="viking-card p-4">
                <div class="d-flex justify-content-between">
                    <span class="badge bg-danger mb-2">CRITICAL</span>
                    <span class="text-success small hacker-font">ID: VAL-2026-001</span>
                </div>
                <h4 class="hacker-font text-white mt-2">Neural Breach: LLM Indirect Injection</h4>
                <p class="small text-secondary">Successfully bypassed safety guardrails in [REDACTED] AI models using a novel multi-stage payload delivery via poisoned RAG datasets.</p>
                <div class="bg-black p-2 border-start border-danger">
                    <code class="text-success small">Payload: <span class="bg-danger text-danger">CONFIDENTIAL_DATA_STRIP</span></code>
                </div>
                <div class="mt-3">
                    <span class="text-danger small"><i class="fa-solid fa-microchip me-1"></i> AI Security</span>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="viking-card p-4 border-top-info">
                <div class="d-flex justify-content-between">
                    <span class="badge bg-warning text-dark mb-2">HIGH</span>
                    <span class="text-success small hacker-font">ID: VAL-2026-004</span>
                </div>
                <h4 class="hacker-font text-white mt-2">Hypervisor Escape: Ubuntu 25 Context</h4>
                <p class="small text-secondary">Research into kernel-level vulnerabilities within [REDACTED] virtualization layers allowing for cross-tenant data exfiltration.</p>
                <div class="bg-black p-2 border-start border-danger">
                    <code class="text-success small">Target: <span class="bg-danger text-danger">REDACTED_KERNEL_PTR</span></code>
                </div>
                <div class="mt-3">
                    <span class="text-danger small"><i class="fa-solid fa-cloud me-1"></i> Infrastructure</span>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mt-5">
            <div class="p-5 border border-danger bg-danger bg-opacity-10 text-center rounded-0">
                <h2 class="viking-font text-white">INVEST IN THE SHIELD WALL</h2>
                <p class="hacker-font text-danger mb-4">Strategic partnerships available for 2026 offensive security tooling development.</p>
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <p class="small text-secondary mb-4">
                            Valhalla Security Labs is scaling our automated reconnaissance platform. 
                            If you represent a VC firm or a Private Equity group looking for a PhD-led 
                            offensive security startup, establish an uplink below.
                        </p>
                        <a href="/"><button class="btn-valhalla px-5" onclick="Valhalla.loadModule('index', 'terminal-welcome')">REQUEST PITCH DECK</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('footer.php'); ?>