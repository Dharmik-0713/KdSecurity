<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KdSecurity | Elite Cyber Security Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        cyber: {
                            blue: '#00f2ff',
                            dark: '#0a0a0a',
                            bg: '#050505',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 10px rgba(0, 242, 255, 0.3)' },
                            '100%': { boxShadow: '0 0 30px rgba(0, 242, 255, 0.8)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@400;600;700&display=swap');

        .font-cyber { font-family: 'Orbitron', 'Rajdhani', sans-serif; }
        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #00f2ff 50%, #ffffff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .cyber-border {
            position: relative;
        }
        .cyber-border::before {
            content: '';
            position: absolute;
            inset: 0;
            padding: 2px;
            background: linear-gradient(135deg, #00f2ff, transparent);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: destination-out;
            mask-composite: exclude;
            pointer-events: none;
            border-radius: inherit;
        }
        .grid-bg {
            background-size: 40px 40px;
            background-image: linear-gradient(to right, rgba(0, 242, 255, 0.05) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(0, 242, 255, 0.05) 1px, transparent 1px);
        }
    </style>
</head>
<body class="bg-cyber-dark text-white font-sans antialiased overflow-x-hidden grid-bg">

    <!-- Background Glow -->
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-cyber-blue/10 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-cyber-blue/10 rounded-full blur-[120px] animate-pulse delay-700"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 p-6 bg-black/60 backdrop-blur-md border-b border-cyber-blue/20">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-4">
            <div class="text-2xl font-black tracking-tighter text-cyber-blue font-cyber">
                Kd<span class="text-white">Security</span>
            </div>
            <div class="hidden md:flex space-x-8 text-sm uppercase tracking-widest">
                <a href="/services" class="text-gray-300 hover:text-cyber-blue transition">Services</a>
                <a href="/portfolio" class="text-gray-300 hover:text-cyber-blue transition">Portfolio</a>
                <a href="/login" class="text-gray-300 hover:text-white transition">Login</a>
            </div>
            <a href="/contact" class="bg-cyber-blue text-black px-6 py-2.5 rounded-full font-bold hover:bg-white transition cyber-border">Get Audit</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center justify-center text-center px-4 pt-20">
        <div class="max-w-5xl mx-auto">
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full border border-cyber-blue/30 bg-cyber-blue/10 mb-8 animate-pulse">
                <span class="w-2 h-2 rounded-full bg-cyber-blue animate-ping"></span>
                <span class="text-xs uppercase tracking-widest text-cyber-blue font-bold">SECURED • VERIFIED • TRUSTED</span>
            </div>
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-black mb-6 leading-tight font-cyber">
                FORTIFYING THE <br>
                <span class="text-gradient">DIGITAL FRONTIER</span>
            </h1>
            <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
                KdSecurity provides cutting-edge vulnerability assessment and penetration testing.<br>
                We secure your applications before the bad guys exploit them.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/contact" class="px-8 py-5 bg-cyber-blue text-black font-bold rounded-xl hover:bg-white transition-all glow transform hover:scale-105 font-cyber">
                    Request Penetration Test
                </a>
                <a href="/services" class="px-8 py-5 border border-cyber-blue text-cyber-blue font-bold rounded-xl hover:bg-cyber-blue hover:text-black transition-all font-cyber">
                    Our Services
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="border-y border-cyber-blue/10 bg-black/30 py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center p-6 rounded-xl bg-black/20 border border-cyber-blue/10 hover:border-cyber-blue/50 transition">
                    <div class="text-cyber-blue text-3xl font-black font-cyber mb-2">500+</div>
                    <div class="text-gray-400 text-sm uppercase tracking-widest">Audits Completed</div>
                </div>
                <div class="text-center p-6 rounded-xl bg-black/20 border border-cyber-blue/10 hover:border-cyber-blue/50 transition">
                    <div class="text-cyber-blue text-3xl font-black font-cyber mb-2">99.9%</div>
                    <div class="text-gray-400 text-sm uppercase tracking-widest">Uptime Guaranteed</div>
                </div>
                <div class="text-center p-6 rounded-xl bg-black/20 border border-cyber-blue/10 hover:border-cyber-blue/50 transition">
                    <div class="text-cyber-blue text-3xl font-black font-cyber mb-2">24/7</div>
                    <div class="text-gray-400 text-sm uppercase tracking-widest">Support Available</div>
                </div>
                <div class="text-center p-6 rounded-xl bg-black/20 border border-cyber-blue/10 hover:border-cyber-blue/50 transition">
                    <div class="text-cyber-blue text-3xl font-black font-cyber mb-2">50+</div>
                    <div class="text-gray-400 text-sm uppercase tracking-widest">Vulnerability Types</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-24 bg-cyber-dark">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-black font-cyber mb-4">Core Services</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Comprehensive security testing tailored to your needs</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Service Card 1 -->
                <div class="group p-8 rounded-2xl border border-cyber-blue/10 bg-black/40 hover:bg-cyber-blue/10 hover:border-cyber-blue/40 transition-all duration-300 cyber-border">
                    <div class="w-12 h-12 bg-cyber-blue/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyber-blue group-hover:text-black transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold font-cyber mb-3">Vulnerability Assessment</h3>
                    <p class="text-gray-400 text-sm mb-6">Identify security weaknesses in your applications before attackers can exploit them.</p>
                    <a href="/contact" class="text-xs uppercase tracking-widest text-cyber-blue font-bold hover:underline">Learn more →</a>
                </div>
                <!-- Service Card 2 -->
                <div class="group p-8 rounded-2xl border border-cyber-blue/10 bg-black/40 hover:bg-cyber-blue/10 hover:border-cyber-blue/40 transition-all duration-300 cyber-border">
                    <div class="w-12 h-12 bg-cyber-blue/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyber-blue group-hover:text-black transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold font-cyber mb-3">Penetration Testing</h3>
                    <p class="text-gray-400 text-sm mb-6">Simulate real-world attacks to test your defenses and find critical flaws.</p>
                    <a href="/contact" class="text-xs uppercase tracking-widest text-cyber-blue font-bold hover:underline">Learn more →</a>
                </div>
                <!-- Service Card 3 -->
                <div class="group p-8 rounded-2xl border border-cyber-blue/10 bg-black/40 hover:bg-cyber-blue/10 hover:border-cyber-blue/40 transition-all duration-300 cyber-border">
                    <div class="w-12 h-12 bg-cyber-blue/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-cyber-blue group-hover:text-black transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold font-cyber mb-3">Security Auditing</h3>
                    <p class="text-gray-400 text-sm mb-6">Full security compliance audits with detailed reports and recommendations.</p>
                    <a href="/contact" class="text-xs uppercase tracking-widest text-cyber-blue font-bold hover:underline">Learn more →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZmZmZmZmIi8+PC9zdmc+')] opacity-5"></div>
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <div class="inline-flex items-center space-x-2 px-4 py-2 rounded-full border border-cyber-blue/30 bg-cyber-blue/10 mb-6">
                <span class="w-2 h-2 rounded-full bg-cyber-blue animate-ping"></span>
                <span class="text-xs uppercase tracking-widest text-cyber-blue font-bold">LIMITED TIME OFFER</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-black font-cyber mb-6">Ready to Secure Your Digital Assets?</h2>
            <p class="text-gray-400 mb-8 max-w-xl mx-auto text-lg">Get a free security consultation and find out where your vulnerabilities lie.</p>
            <a href="/contact" class="px-10 py-5 bg-cyber-blue text-black font-black rounded-xl hover:bg-white transition-all glow transform hover:scale-105 font-cyber uppercase tracking-widest">
                Get Free Audit
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-cyber-blue/10 bg-black py-12">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-xl font-black tracking-tighter text-cyber-blue font-cyber">
                Kd<span class="text-white">Security</span>
            </div>
            <div class="text-gray-400 text-sm">
                &copy; 2026 KdSecurity. All rights reserved.
            </div>
            <div class="flex space-x-6 text-gray-400">
                <a href="#" class="hover:text-cyber-blue transition">Privacy</a>
                <a href="#" class="hover:text-cyber-blue transition">Terms</a>
                <a href="#" class="hover:text-cyber-blue transition">Contact</a>
            </div>
        </div>
    </footer>

</body>
</html>