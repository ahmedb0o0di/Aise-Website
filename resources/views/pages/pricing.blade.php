@extends('layouts.app')

@section('title', 'Pricing')

@section('content')
   <!-- ==================== PAGE HEADER ==================== -->
   <section class="pr-hero text-center">
      <div class="container">
         <div class="sec-badge mx-auto mb-3">Transparent Investment</div>
         <h1 class="pr-hero-title">Simple, Flexible <span class="hl">Pricing Plans</span></h1>
         <p class="pr-hero-desc mx-auto">Choose the model that fits your business best — full one-time ownership with complete source code access, or a worry-free monthly subscription with ongoing support and content management.</p>
      </div>
   </section>

   <!-- ==================== 2-PLAN PRICING CARDS ==================== -->
   <section id="pricing" class="pr-section">
      <div class="container">
         <div class="row g-4 justify-content-center align-items-stretch">
            @foreach($plans->take(2) as $index => $plan)
            <div class="col-lg-5 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
               <div class="pr-card-v2 {{ $plan->is_popular ? 'featured' : '' }} w-100">
                  @if($plan->is_popular)
                     <div class="pr-v2-badge popular"><i class="fas fa-star me-1"></i> Ongoing Support</div>
                  @else
                     <div class="pr-v2-badge ownership"><i class="fas fa-key me-1"></i> Full Ownership</div>
                  @endif

                  <div class="pr-v2-header">
                     <h2 class="pr-v2-name">{{ $plan->name }}</h2>
                     <div class="pr-v2-price">
                        @if($plan->monthly_price !== 'Custom')
                           <span class="pr-v2-cur">{{ $plan->currency }}</span>
                           <span class="pr-v2-amt">{{ $plan->monthly_price }}</span>
                        @else
                           <span class="pr-v2-amt custom">Custom</span>
                        @endif
                        @if(!empty($plan->period_label))
                           <span class="pr-v2-per">{{ $plan->period_label }}</span>
                        @endif
                     </div>
                     @if(!empty($plan->description))
                        <p class="pr-v2-desc">{{ $plan->description }}</p>
                     @endif
                  </div>

                  <div class="pr-v2-divider"></div>

                  <div class="pr-v2-features-wrap">
                     <div class="pr-v2-features-label">What's included</div>
                     @if(!empty($plan->features) && is_array($plan->features))
                        <ul class="pr-v2-feats">
                           @foreach($plan->features as $f)
                              <li class="{{ empty($f['included']) ? 'excluded' : 'included' }}">
                                 <span class="pr-feat-ico">
                                    <i class="fas {{ !empty($f['included']) ? 'fa-check' : 'fa-times' }}"></i>
                                 </span>
                                 <span class="pr-feat-txt">{{ $f['text'] ?? '' }}</span>
                              </li>
                           @endforeach
                        </ul>
                     @endif
                  </div>

                  <div class="pr-v2-footer">
                     <a href="#contact" class="pr-v2-btn pr-select-plan" data-plan="{{ $plan->name }}">
                        <span>{{ $plan->button_text ?: 'Get Started' }}</span>
                        <i class="fas fa-arrow-right"></i>
                     </a>
                  </div>
               </div>
            </div>
            @endforeach
         </div>

         <!-- ==================== FEATURE COMPARISON TABLE ==================== -->
         <div class="row justify-content-center mt-5 pt-4">
            <div class="col-lg-10" data-aos="fade-up">
               <div class="text-center mb-4">
                  <div class="sec-badge mx-auto mb-2">Side-by-Side</div>
                  <h2 class="sec-title">Compare Plans at a Glance</h2>
               </div>
               <div class="pr-compare-card">
                  <div class="table-responsive">
                     <table class="table pr-compare-table mb-0">
                        <thead>
                           <tr>
                              <th class="col-feature">Feature</th>
                              <th class="text-center col-plan">One-Time Payment</th>
                              <th class="text-center col-plan highlight">Monthly Plan</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>Source Code Ownership</td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Full Ownership</span></td>
                              <td class="text-center"><span class="pr-cmp-no"><i class="fas fa-times-circle me-1"></i> Not Free</span></td>
                           </tr>
                           <tr>
                              <td>Code Documentation</td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Full Documentation</span></td>
                              <td class="text-center"><span class="pr-cmp-muted">—</span></td>
                           </tr>
                           <tr>
                              <td>Dashboard Training</td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Full Training</span></td>
                              <td class="text-center"><span class="pr-cmp-muted">—</span></td>
                           </tr>
                           <tr>
                              <td>SEO / GEO / AEO Structured</td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Included</span></td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Included</span></td>
                           </tr>
                           <tr>
                              <td>User-Friendly Interface</td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Included</span></td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Included</span></td>
                           </tr>
                           <tr>
                              <td>Technical Support</td>
                              <td class="text-center"><span class="pr-cmp-info">1 Month Free After Delivery</span></td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Lifetime (While Subscribed)</span></td>
                           </tr>
                           <tr>
                              <td>Maintenance</td>
                              <td class="text-center"><span class="pr-cmp-no"><i class="fas fa-times-circle me-1"></i> Not Free</span></td>
                              <td class="text-center"><span class="pr-cmp-muted">—</span></td>
                           </tr>
                           <tr>
                              <td>Hosting &amp; Domain Account Access</td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Full Access</span></td>
                              <td class="text-center"><span class="pr-cmp-muted">—</span></td>
                           </tr>
                           <tr>
                              <td>Data Entry</td>
                              <td class="text-center"><span class="pr-cmp-info">For Launching Only</span></td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Free</span></td>
                           </tr>
                           <tr>
                              <td>Data Creation</td>
                              <td class="text-center"><span class="pr-cmp-no"><i class="fas fa-times-circle me-1"></i> Not Free</span></td>
                              <td class="text-center"><span class="pr-cmp-yes"><i class="fas fa-check-circle me-1"></i> Free</span></td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- ==================== CONTACT FORM ==================== -->
   <section id="contact" class="py-5" style="background: var(--bg);">
      <div class="container">
         <div class="row sec-hd text-center mb-4">
            <div class="col-12" data-aos="fade-up">
               <div class="sec-badge mx-auto mb-2"><i class="fas fa-paper-plane me-1"></i> Get in Touch</div>
               <h2 class="sec-title">Start Your Project <span class="hl">Today</span></h2>
               <p class="sec-desc mx-auto" style="max-width: 640px;">Tell us which plan interests you and share a few details about your project. Our team will respond within 24 hours.</p>
            </div>
         </div>
         <div class="row g-5 align-items-start">
            <div class="col-lg-4" data-aos="fade-right">
               <div class="ci-item">
                  <div class="ci-ico"><i class="fas fa-map-marker-alt"></i></div>
                  <div>
                     <div class="ci-lbl">Our Headquarters</div>
                     <div class="ci-val">
                        @if(!empty($settings->google_map_link))
                           <a href="{{ $settings->google_map_link }}" target="_blank" rel="noopener noreferrer" class="text-reset text-decoration-none">
                              {{ $settings->contact_address }} <i class="fas fa-external-link-alt ms-1 small text-primary"></i>
                           </a>
                        @else
                           {{ $settings->contact_address }}
                        @endif
                     </div>
                  </div>
               </div>
               <div class="ci-item">
                  <div class="ci-ico"><i class="fas fa-phone"></i></div>
                  <div>
                     <div class="ci-lbl">Phone Direct</div>
                     <div class="ci-val">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->contact_phone) }}" class="text-reset text-decoration-none">{{ $settings->contact_phone }}</a>
                        @if(!empty($settings->contact_phone_secondary))
                           <br><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->contact_phone_secondary) }}" class="text-reset text-decoration-none">{{ $settings->contact_phone_secondary }}</a>
                        @endif
                     </div>
                  </div>
               </div>
               <div class="ci-item">
                  <div class="ci-ico"><i class="fas fa-envelope"></i></div>
                  <div>
                     <div class="ci-lbl">Email Inquiries</div>
                     <div class="ci-val">
                        <a href="mailto:{{ $settings->contact_email }}" class="text-reset text-decoration-none">{{ $settings->contact_email }}</a>
                        @if(!empty($settings->contact_email_secondary))
                           <br><a href="mailto:{{ $settings->contact_email_secondary }}" class="text-reset text-decoration-none">{{ $settings->contact_email_secondary }}</a>
                        @endif
                     </div>
                  </div>
               </div>
               <div class="ci-item">
                  <div class="ci-ico"><i class="fas fa-clock"></i></div>
                  <div>
                     <div class="ci-lbl">Business Hours</div>
                     <div class="ci-val">{{ $settings->business_hours }}</div>
                  </div>
               </div>
            </div>
            <div class="col-lg-8" data-aos="fade-left">
               <div class="cf-wrap">
                  <form id="contactForm">
                     @csrf
                     <div class="row g-3">
                        <div class="col-md-6">
                           <label class="form-label">First Name *</label>
                           <input type="text" name="first_name" class="form-control" placeholder="Your first name" required>
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Last Name</label>
                           <input type="text" name="last_name" class="form-control" placeholder="Your last name">
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Email Address *</label>
                           <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Phone Number</label>
                           <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Company / Brand</label>
                           <input type="text" name="company" class="form-control" placeholder="Your company name">
                        </div>
                        <div class="col-md-6">
                           <label class="form-label">Service of Interest</label>
                           <select name="service_of_interest" class="form-select">
                              <option value="">Select a service</option>
                              @foreach($services as $svc)
                                 <option value="{{ $svc->title }}">{{ $svc->title }}</option>
                              @endforeach
                           </select>
                        </div>
                        <div class="col-12">
                           <label class="form-label">Project Budget</label>
                           <select name="budget" class="form-select">
                              <option value="">Select budget range</option>
                              <option>Under $1,000/month</option>
                              <option>$1,000 – $3,000/month</option>
                              <option>$3,000 – $10,000/month</option>
                              <option>$10,000+/month</option>
                              <option>Let's discuss</option>
                           </select>
                        </div>
                        <div class="col-12">
                           <label class="form-label">Tell Us About Your Project *</label>
                           <textarea name="message" id="pricingMessage" class="form-control" rows="5" placeholder="Describe your goals, challenges, and timeline..." required></textarea>
                        </div>
                        <div class="col-12">
                           <button type="submit" class="btn-p w-100 justify-content-center" id="cfSubmit">
                              Send Message <i class="fas fa-paper-plane ms-1"></i>
                           </button>
                        </div>
                     </div>
                  </form>
                  <div id="cfFeedback" class="alert alert-success mt-3" style="display:none;"></div>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- ==================== FAQS ==================== -->
   @if($faqs->count() > 0)
   <section id="faq" class="py-5" style="background:var(--bg2);">
      <div class="container">
         <div class="row sec-hd text-center">
            <div class="col-12">
               <div class="sec-badge mx-auto">FAQ</div>
               <h2 class="sec-title">Common Questions About Our Plans</h2>
            </div>
         </div>
         <div class="row justify-content-center">
            <div class="col-lg-8">
               <div class="accordion faq-acc" id="faqAcc">
                  @foreach($faqs as $index => $faq)
                  <div class="accordion-item">
                     <h2 class="accordion-header">
                        <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#fq{{ $faq->id }}">
                           {{ $faq->question }}
                        </button>
                     </h2>
                     <div id="fq{{ $faq->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#faqAcc">
                        <div class="accordion-body">{{ $faq->answer }}</div>
                     </div>
                  </div>
                  @endforeach
               </div>
            </div>
         </div>
      </div>
   </section>
   @endif
@endsection

@push('scripts')
<script>
   $(document).ready(function() {
      $('.pr-select-plan').on('click', function(e) {
         const planName = $(this).data('plan');
         const msgField = $('#pricingMessage');
         if (planName && msgField.length) {
            msgField.val("Hi, I'm interested in the " + planName + ". ");
         }
         const target = $('#contact');
         if (target.length) {
            e.preventDefault();
            $('html, body').animate({ scrollTop: target.offset().top - 80 }, 450, function() {
               msgField.trigger('focus');
            });
         }
      });

      $('#contactForm').on('submit', function(e) {
         e.preventDefault();
         const btn = $('#cfSubmit');
         btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Sending...');

         $.ajax({
            url: "{{ route('contact.submit') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(res) {
               $('#cfFeedback').removeClass('alert-danger').addClass('alert-success').text(res.message).fadeIn();
               $('#contactForm')[0].reset();
               btn.prop('disabled', false).html('Send Message <i class="fas fa-paper-plane ms-1"></i>');
            },
            error: function(err) {
               const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'An error occurred. Please try again.';
               $('#cfFeedback').removeClass('alert-success').addClass('alert-danger').text(msg).fadeIn();
               btn.prop('disabled', false).html('Send Message <i class="fas fa-paper-plane ms-1"></i>');
            }
         });
      });
   });
</script>
@endpush
