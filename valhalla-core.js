/**
 * VALHALLA SECURITY LABS - CORE TACTICAL FUNCTIONS
 * Powered by Vargr | Sci-Fi / Nordic Interface Logic
 */

const Valhalla = {
    
    // 1. TERMINAL TYPEWRITER EFFECT
    // Use: Valhalla.type('id', 'Your message in runes or code...')
    type: (elementId, message, speed = 50) => {
        let i = 0;
        const element = document.getElementById(elementId);
        element.innerHTML = ""; // Clear existing
        
        function typing() {
            if (i < message.length) {
                element.innerHTML += message.charAt(i);
                i++;
                setTimeout(typing, speed);
            }
        }
        typing();
    },

    // 2. AJAX DYNAMIC CONTENT LOADER
    // Fetches data from PHP endpoints without page reload
    loadModule: async (moduleName, containerId) => {
        const container = document.getElementById(containerId);
        container.innerHTML = '<div class="hacker-font text-danger glitch-text">>> LOADING VALHALLA MODULE...</div>';
        
        try {
            const response = await fetch(`modules/${moduleName}.php`);
            if (!response.ok) throw new Error('Module Not Found');
            const data = await response.text();
            
            // Add a slight delay for the "system scanning" feel
            setTimeout(() => {
                container.innerHTML = data;
                console.log(`[SYS] Module ${moduleName} deployed.`);
            }, 800);
            
        } catch (error) {
            container.innerHTML = `<div class="text-danger">!! ERROR: ${error.message}</div>`;
        }
    },

    // 3. GLITCH INITIALIZER
    // Adds a random glitch effect to elements with the .viking-glitch class
    initGlitches: () => {
        const elements = document.querySelectorAll('.viking-glitch');
        elements.forEach(el => {
            el.addEventListener('mouseover', () => {
                el.style.textShadow = "2px 0 #ff0000, -2px 0 #00ff41";
                setTimeout(() => { el.style.textShadow = "none"; }, 150);
            });
        });
    },

    // 4. BIOMETRIC SIMULATION
    // Updates a "Heart Rate" or "System Load" counter
    startSystemMetrics: () => {
        setInterval(() => {
            const bpm = Math.floor(Math.random() * (130 - 110) + 110); // Reflecting your real-world RHR for the persona
            const metric = document.getElementById('sys-heart-rate');
            if(metric) metric.innerText = `${bpm} BPM`;
        }, 2000);
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    console.log(">> [VALHALLA] Shield-Wall Initialized.");
    Valhalla.initGlitches();
    Valhalla.startSystemMetrics();
    
    // Welcome message if we have a terminal div
    if(document.getElementById('terminal-welcome')) {
        Valhalla.type('terminal-welcome', 'AUTHENTICATING OPERATOR: VARGR... [SUCCESS] | WELCOME TO VALHALLA SECURITY LABS.');
    }
});