<x-layouts.app title="Contact Us - QFS DailyNews">
    <x-page-hero 
        title="Get in Touch" 
        description="Have questions or want to collaborate? We're here to provide clarity and support for your journey."
        backgroundImage="https://images.unsplash.com/photo-1516387938699-a93567ec168e?auto=format&fit=crop&q=80&w=2000"
        :breadcrumbs="['Contact' => '#']"
    />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5">
                <div class="sticky top-32">
                    <h2 class="h-display text-3xl font-bold tracking-tight text-slate-900 mb-4">Let's Connect</h2>
                    <p class="text-lg text-slate-600 leading-relaxed mb-8">
                        Share what you’re working on, what you need, and what “success” looks like. We’ll respond with clarity.
                    </p>

                    <div class="mt-8 card p-7">
                        <div class="text-sm font-semibold text-slate-900 mb-4">Contact Information</div>
                        <div class="mt-3 grid gap-4 text-sm text-slate-700">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-[color:var(--color-accent)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <div>
                                    <strong class="block text-slate-900 mb-1">Headquarters</strong>
                                    Birmingham, United Kingdom
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-[color:var(--color-accent)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                <div>
                                    <strong class="block text-slate-900 mb-1">Phone Number</strong>
                                    <a href="tel:+441210000000" class="hover:text-[color:var(--color-accent)] transition-colors">+44 121 000 0000</a>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-[color:var(--color-accent)] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                <div>
                                    <strong class="block text-slate-900 mb-1">Email</strong>
                                    <a href="mailto:contact@qfs-dailynews.online" class="hover:text-[color:var(--color-accent)] transition-colors">contact@qfs-dailynews.online</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="card p-8 sm:p-10">
                    <livewire:contact-form />
                </div>
            </div>
        </div>
        
        <div class="mt-16 sm:mt-24">
            <h3 class="h-display text-2xl font-bold text-slate-900 mb-6 text-center">Visit Us</h3>
            <div class="card overflow-hidden h-96">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d155314.07545084052!2d-2.0229815774577583!3d52.47752146911676!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4870942d1b417173%3A0xca81fef0aeee7998!2sBirmingham%2C%20UK!5e0!3m2!1sen!2sus!4v1716335900000!5m2!1sen!2sus" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</x-layouts.app>
