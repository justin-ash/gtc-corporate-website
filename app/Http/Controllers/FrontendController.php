<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Milestone;
use App\Models\Contact;
use App\Models\NewsletterSubscriber;
use App\Models\SeoPage;
use App\Mail\ContactInquiryAdminMail;
use App\Mail\ContactInquiryUserMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    public function home()
    {
        $banners = Banner::where('is_active', 1)->get();
        $services = Service::where('is_active', 1)->get();
        $projects = Project::where('is_active', 1)->get();
        $testimonials = Testimonial::where('is_active', 1)->get();
        $milestones = Milestone::orderBy('year', 'asc')->get();

        return view('frontend.home', compact('banners', 'services', 'projects', 'testimonials', 'milestones'));
    }

    public function about()
    {
        $milestones = Milestone::orderBy('year', 'asc')->get();
        $testimonials = Testimonial::where('is_active', 1)->get();
        $projects = Project::where('is_active', 1)->get();

        return view('frontend.about', compact('milestones', 'testimonials', 'projects'));
    }

    public function services()
    {
        $services = Service::where('is_active', 1)->get();
        return view('frontend.services', compact('services'));
    }

    public function portfolio()
    {
        $projects = Project::where('is_active', 1)->get();
        return view('frontend.portfolio', compact('projects'));
    }

    public function projectDetail($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $otherProjects = Project::where('id', '!=', $project->id)->where('is_active', 1)->get();

        return view('frontend.project-detail', compact('project', 'otherProjects'));
    }

    public function gallery()
    {
        $projects = Project::where('is_active', 1)->get();
        return view('frontend.gallery', compact('projects'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|max:3000',
        ]);

        // 1. Insert into database
        $contact = Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'],
            'is_read' => 0,
        ]);

        // 2. Dispatch Email Notifications
        try {
            $adminEmail = setting('email') ?: config('mail.from.address', 'contact@greentopit.com');

            // Send notification to Admin
            Mail::to($adminEmail)->send(new ContactInquiryAdminMail($contact));

            // Send confirmation acknowledgment to Customer
            if (!empty($contact->email)) {
                Mail::to($contact->email)->send(new ContactInquiryUserMail($contact));
            }
        } catch (\Throwable $e) {
            Log::error('Failed to send contact inquiry email: ' . $e->getMessage(), [
                'contact_id' => $contact->id,
                'email' => $contact->email,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => 'Thank you! Your message has been sent successfully. We will get back to you shortly.',
                'csrf_token' => csrf_token()
            ]);
        }

        return back()->with('contact_success', 'Thank you! Your message has been sent successfully. We will get back to you shortly.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        NewsletterSubscriber::firstOrCreate(
            ['email' => $validated['email']],
            ['is_active' => 1]
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => true,
                'message' => 'Thank you for subscribing to our newsletter!',
                'csrf_token' => csrf_token()
            ]);
        }

        return back()->with('newsletter_success', 'Thank you for subscribing to our newsletter!');
    }
}
