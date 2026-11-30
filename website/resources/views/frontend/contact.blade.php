<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Audit | KdSecurity</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { colors: { cyber: { blue: '#00f2ff', dark: '#0a0a0a' } } } } }
    </script>
    <style>
        .plan-card, .advance-card {
            cursor: pointer;
            transition: border-color .2s ease, background-color .2s ease;
        }
        .plan-card:hover, .advance-card:hover {
            border-color: rgba(0, 242, 255, 0.6);
        }
        .plan-card.selected, .advance-card.selected {
            border-color: #00f2ff;
            background: rgba(0, 242, 255, 0.08);
        }
        .step-pane { animation: stepIn .25s ease both; }
        @keyframes stepIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-cyber-dark text-white font-sans antialiased">
    <!-- Navigation -->
    <nav class="flex items-center justify-between px-6 py-4 bg-black/50 backdrop-blur-md border-b border-cyber-blue/20">
        <div class="text-xl font-bold tracking-tighter text-cyber-blue"><a href="/" class="hover:text-white transition">Kd<span class="text-white">Security</span></a></div>
        <div class="space-x-6 text-xs uppercase tracking-widest flex items-center">
            <a href="/" class="hover:text-cyber-blue transition">Home</a>
            <a href="/services" class="hover:text-cyber-blue transition">Services</a>
            <a href="/portfolio" class="hover:text-cyber-blue transition">Portfolio</a>
            <a href="/contact" class="bg-cyber-blue text-black px-5 py-2 rounded-full font-bold hover:bg-white transition">Get Audit</a>
        </div>
    </nav>

    <main class="w-full max-w-3xl mx-auto px-6 py-14">
        <div class="mb-10 text-center">
            <h1 class="text-4xl font-black uppercase tracking-wider text-cyber-blue">Get Security Audit</h1>
            <p class="text-gray-400 text-sm mt-4">Follow the steps below to request your security assessment.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-900/40 border border-green-700/50 text-green-400 px-4 py-3 rounded-lg text-sm mb-6 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-900/40 border border-red-700/50 text-red-400 px-4 py-3 rounded-lg text-sm mb-6">
                <p class="font-bold mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Step indicator -->
        <div class="flex items-center justify-center gap-3 mb-8 text-[11px] uppercase tracking-widest">
            <span id="step-1-label" class="text-cyber-blue font-bold">1 · Select Plan</span>
            <span class="w-6 h-px bg-gray-700"></span>
            <span id="step-2-label" class="text-gray-600 font-bold">2 · Your Details</span>
            <span class="w-6 h-px bg-gray-700"></span>
            <span id="step-3-label" class="text-gray-600 font-bold">3 · Payment Advance</span>
        </div>

        <form id="audit-form" action="{{ route('contact.store') }}" method="POST">
            @csrf
            <input type="hidden" name="package" id="selected-package" value="pro">
            <input type="hidden" name="advance_percentage" id="selected-advance" value="0">

            <!-- STEP 1: Select Plan -->
            <section id="step-1" class="step-pane space-y-4">
                <h2 class="text-lg font-bold text-center mb-6 uppercase tracking-wider">Choose an Audit Plan</h2>

                <div class="grid md:grid-cols-3 gap-4">
                    <!-- Basic Plan -->
                    <div class="plan-card rounded-xl border border-gray-800 bg-black/40 p-5 flex flex-col justify-between" onclick="selectPlan('basic', this)">
                        <div>
                            <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Basic</span>
                            <h3 class="text-xl font-bold text-cyber-blue mt-1">₹15,000</h3>
                            <p class="text-xs text-gray-400 mt-2">Essential vulnerability scanning for small websites.</p>
                        </div>
                        <ul class="text-xs text-gray-400 space-y-1.5 mt-4 border-t border-gray-800 pt-3">
                            <li>✓ OWASP Top 10 Scan</li>
                            <li>✓ PDF Audit Report</li>
                            <li>✓ 3-Day Turnaround</li>
                        </ul>
                    </div>

                    <!-- Pro Plan (Default) -->
                    <div class="plan-card selected rounded-xl border border-gray-800 bg-black/40 p-5 flex flex-col justify-between" onclick="selectPlan('pro', this)">
                        <div>
                            <span class="text-xs text-cyber-blue uppercase font-bold tracking-wider">Most Popular</span>
                            <h3 class="text-xl font-bold text-cyber-blue mt-1">₹35,000</h3>
                            <p class="text-xs text-gray-400 mt-2">Full manual penetration testing + remediation guide.</p>
                        </div>
                        <ul class="text-xs text-gray-400 space-y-1.5 mt-4 border-t border-gray-800 pt-3">
                            <li>✓ Deep Manual Pentest</li>
                            <li>✓ Exploit Proof-of-Concepts</li>
                            <li>✓ Free Re-test Included</li>
                        </ul>
                    </div>

                    <!-- Enterprise Plan -->
                    <div class="plan-card rounded-xl border border-gray-800 bg-black/40 p-5 flex flex-col justify-between" onclick="selectPlan('enterprise', this)">
                        <div>
                            <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Enterprise</span>
                            <h3 class="text-xl font-bold text-cyber-blue mt-1">₹75,000</h3>
                            <p class="text-xs text-gray-400 mt-2">Comprehensive source code audit & infrastructure review.</p>
                        </div>
                        <ul class="text-xs text-gray-400 space-y-1.5 mt-4 border-t border-gray-800 pt-3">
                            <li>✓ Full Source Code Audit</li>
                            <li>✓ API & Cloud Config Check</li>
                            <li>✓ 1-on-1 Developer Support</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-8 text-center">
                    <button type="button" onclick="goToStep(2)" class="bg-cyber-blue text-black font-bold text-xs uppercase tracking-wider px-8 py-3 rounded-lg hover:bg-white transition">
                        Continue →
                    </button>
                </div>
            </section>

            <!-- STEP 2: Contact Form -->
            <section id="step-2" class="hidden step-pane rounded-xl border border-cyber-blue/25 bg-black/40 p-6 space-y-4">
                <h2 class="text-lg font-bold mb-4 uppercase tracking-wider text-cyber-blue">Enter Your Details</h2>

                <div>
                    <label class="block text-xs font-medium mb-1 text-gray-400">Full Name *</label>
                    <input type="text" name="full_name" id="input-name" required placeholder="John Doe" class="w-full bg-cyber-dark border border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-gray-400">Email Address *</label>
                    <input type="email" name="email" id="input-email" required placeholder="john@example.com" class="w-full bg-cyber-dark border border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-gray-400">Phone Number</label>
                    <input type="tel" name="phone" placeholder="+91 98765 43210" class="w-full bg-cyber-dark border border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-gray-400">Website / App URL</label>
                    <input type="url" name="website_url" placeholder="https://example.com" class="w-full bg-cyber-dark border border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:border-cyber-blue outline-none placeholder-gray-600">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-gray-400">Message / Security Scope</label>
                    <textarea name="message" rows="3" placeholder="Describe scope, specific requirements..." class="w-full bg-cyber-dark border border-gray-700 rounded-lg px-3 py-2.5 text-sm focus:border-cyber-blue outline-none placeholder-gray-600 resize-none"></textarea>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-800">
                    <button type="button" onclick="goToStep(1)" class="text-xs text-gray-400 hover:text-cyber-blue transition">← Back to Plans</button>
                    <button type="button" onclick="validateAndGoToStep3()" class="bg-cyber-blue text-black font-bold text-xs uppercase tracking-wider px-6 py-2.5 rounded-lg hover:bg-white transition">
                        Submit & Select Advance →
                    </button>
                </div>
            </section>

            <!-- STEP 3: Select Advance Option & Finalize -->
            <section id="step-3" class="hidden step-pane rounded-xl border border-cyber-blue/25 bg-black/40 p-6 space-y-4">
                <h2 class="text-lg font-bold mb-2 uppercase tracking-wider text-cyber-blue">Select Payment Advance</h2>
                <p class="text-xs text-gray-400 mb-6">Choose how much advance payment you want to proceed with. Click an option to finalize your submission.</p>

                <div class="grid grid-cols-2 gap-4">
                    <!-- 0% Advance -->
                    <div class="advance-card rounded-xl border border-gray-800 p-5 text-center" onclick="submitWithAdvance('0', this)">
                        <span class="text-2xl font-black text-cyber-blue block">0%</span>
                        <span class="text-xs uppercase tracking-wider text-gray-400 font-bold block mt-1">No Advance</span>
                        <p class="text-[11px] text-gray-500 mt-2">Pay full amount after delivery</p>
                    </div>

                    <!-- 25% Advance -->
                    <div class="advance-card rounded-xl border border-gray-800 p-5 text-center" onclick="submitWithAdvance('25', this)">
                        <span class="text-2xl font-black text-cyber-blue block">25%</span>
                        <span class="text-xs uppercase tracking-wider text-gray-400 font-bold block mt-1">Quarter Advance</span>
                        <p class="text-[11px] text-gray-500 mt-2">Pay 25% to initiate audit</p>
                    </div>

                    <!-- 50% Advance -->
                    <div class="advance-card rounded-xl border border-gray-800 p-5 text-center" onclick="submitWithAdvance('50', this)">
                        <span class="text-2xl font-black text-cyber-blue block">50%</span>
                        <span class="text-xs uppercase tracking-wider text-gray-400 font-bold block mt-1">Half Advance</span>
                        <p class="text-[11px] text-gray-500 mt-2">Pay 50% now, 50% on completion</p>
                    </div>

                    <!-- 100% Advance -->
                    <div class="advance-card rounded-xl border border-gray-800 p-5 text-center" onclick="submitWithAdvance('100', this)">
                        <span class="text-2xl font-black text-cyber-blue block">100%</span>
                        <span class="text-xs uppercase tracking-wider text-gray-400 font-bold block mt-1">Full Payment</span>
                        <p class="text-[11px] text-gray-500 mt-2">Pay full amount upfront</p>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-gray-800 mt-6">
                    <button type="button" onclick="goToStep(2)" class="text-xs text-gray-400 hover:text-cyber-blue transition">← Back to Details</button>
                    <span class="text-[11px] text-gray-500">Click any advance option above to submit</span>
                </div>
            </section>
        </form>
    </main>

    <script>
        let currentStep = 1;

        function selectPlan(planName, cardElement) {
            document.getElementById('selected-package').value = planName;
            document.querySelectorAll('.plan-card').forEach(el => el.classList.remove('selected'));
            cardElement.classList.add('selected');
        }

        function goToStep(step) {
            currentStep = step;
            document.getElementById('step-1').classList.toggle('hidden', step !== 1);
            document.getElementById('step-2').classList.toggle('hidden', step !== 2);
            document.getElementById('step-3').classList.toggle('hidden', step !== 3);

            // Update Labels
            document.getElementById('step-1-label').className = step >= 1 ? 'text-cyber-blue font-bold' : 'text-gray-600 font-bold';
            document.getElementById('step-2-label').className = step >= 2 ? 'text-cyber-blue font-bold' : 'text-gray-600 font-bold';
            document.getElementById('step-3-label').className = step >= 3 ? 'text-cyber-blue font-bold' : 'text-gray-600 font-bold';

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function validateAndGoToStep3() {
            const name = document.getElementById('input-name').value.trim();
            const email = document.getElementById('input-email').value.trim();

            if (!name || !email) {
                alert('Please enter your Name and Email address.');
                return;
            }

            goToStep(3);
        }

        function submitWithAdvance(percentage, element) {
            document.getElementById('selected-advance').value = percentage;
            document.querySelectorAll('.advance-card').forEach(el => el.classList.remove('selected'));
            element.classList.add('selected');

            // Submit form
            document.getElementById('audit-form').submit();
        }
    </script>
</body>
</html>
