<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function respond(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $query = trim($validated['message']);

        // Optional: Use Gemini API if configured in .env
        $geminiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        if (!empty($geminiKey)) {
            $aiReply = $this->askGemini($query, $geminiKey);
            if ($aiReply !== null) {
                return response()->json([
                    'reply' => $aiReply,
                    'suggestions' => $this->defaultSuggestions(),
                ]);
            }
        }

        // Built-in intelligent website knowledge-base responder
        $result = $this->searchKnowledgeBase($query);

        return response()->json([
            'reply' => $result['reply'],
            'suggestions' => $result['suggestions'],
        ]);
    }

    private function searchKnowledgeBase(string $query): array
    {
        $q = mb_strtolower($query);

        // Greeting check
        if (preg_match('/^(hi|hello|hey|namaste|namaskar|hlo|hola|good morning|good afternoon|good evening)\b/i', $q)) {
            return [
                'reply' => "Namaste! Welcome to **Medhaversum Gurukulam (Talent Gurukul)**, Khatiwala Tank, Indore.\n\nI can help you with:\n• **Programs** (Midbrain Activation, Photographic Memory, Speed Reading, NLP, Child Development)\n• **Dr. Mahesh Sahu (PT)** & About Us\n• **How We Work** (3-step assessment & training process)\n• **Plans, Batches & Free Assessment**\n• **Contact Number, Address & Timings**\n• **FAQs & Policies/Terms**\n\nWhat would you like to know?",
                'suggestions' => ['Programs & Ages', 'Plans & Fees', 'Contact & Timings', 'Book Free Assessment'],
            ];
        }

        $topics = [
            [
                'id' => 'contact',
                'keywords' => ['contact', 'number', 'phone', 'call', 'whatsapp', 'address', 'location', 'where', 'kahan', 'indore', 'khatiwala', 'timing', 'time', 'hours', 'open', 'samay', 'kab', 'visit', 'map', 'helpline'],
                'weight' => 3,
                'title' => 'Contact, Address & Timings',
                'answer' => "**Medhaversum Gurukulam (Talent Gurukul)**\n• **Phone & WhatsApp:** +91 98933 62477\n• **Address:** 584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, Madhya Pradesh 452001\n• **Center Timings:** Monday – Saturday, 09:00 AM – 08:00 PM (Afternoon, evening & Saturday batches available so school hours are not disturbed).",
                'suggestions' => ['Book Free Assessment', 'Programs & Ages', 'Plans & Fees'],
            ],
            [
                'id' => 'plans',
                'keywords' => ['plan', 'plans', 'package', 'packages', 'fee', 'fees', 'price', 'cost', 'charge', 'charges', 'kitna', 'paise', 'payment', 'batch', 'batches', 'cycle', 'duration', '3 month', '6 month', '12 month', 'summer camp', 'online', 'sunday', 'mega class', 'free', 'assessment', 'demo'],
                'weight' => 3,
                'title' => 'Plans, Courses & Offer Fees',
                'answer' => "**Brain Optimization Courses (Online + Sunday Offline Mega Class):**\n• **Schedule:** Regular Online Classes on **Mon, Wed, Thu & Fri (5:00 PM – 6:30 PM, 1.5 hrs)** + **Sunday Offline Mega Class (2.5 hrs)** (see `/classes`).\n• **3 Months Course:** Original ₹18,000 → **Offer Fee ₹15,000** (Mid Brain Activation, Focus, Memory, Smart Study, Certificate).\n• **6 Months Course:** Original ₹36,000 → **Offer Fee ₹33,000** (Includes **Blindfold Chess** & Blindfold Activities).\n• **12 Months Course:** Original ₹72,000 → **Offer Fee ₹70,000** (**Includes 35–40 Days Summer Camp FREE**, NLP Tricks, **Vedic Maths**, Blindfold Recognition, **Seven Chakras Balance**, Intuition Power & Certification).\n• **DMIT Assessment:** Original ₹8,000 → **Offer Fee ₹6,000**.\n• **Initial Consultation:** Free 30-min baseline observation with Dr. Mahesh Sahu. Visit `/plans` or `/classes`, or call **+91 98933 62477**.",
                'suggestions' => ['Book Free Assessment', 'About DMIT', 'Programs & Ages'],
            ],
            [
                'id' => 'dmit',
                'keywords' => ['dmit', 'dermatoglyphics', 'thumb', 'fingerprint', 'multiple intelligence', 'iq', 'career', 'report', 'personality'],
                'weight' => 4,
                'title' => 'DMIT (Dermatoglyphics Multiple Intelligence Test)',
                'answer' => "**DMIT — Scientific Analysis of Your Child's Brain & Personality:**\n• **Offer Fee:** **₹6,000** *(Original ₹8,000)*\n• **How It Works (3 Steps):** 1. Thumb Prints → 2. Detailed Analysis Report *(within 3–4 days)* → 3. Expert Counselling.\n• **What You Get:** Overall Brain Development, Left & Right Brain Performance, Multiple Intelligences, Learning Style & Nature, Strengths & Areas for Improvement, Emotional & Behaviour Profile, IQ/Creativity/Adversity Level, and Career Opportunities.",
                'suggestions' => ['Plans & Fees', 'Book Free Assessment', 'Contact & Timings'],
            ],
            [
                'id' => 'programs',
                'keywords' => ['program', 'programs', 'course', 'courses', 'midbrain', 'memory', 'photographic', 'speed reading', 'quantum', 'nlp', 'vedic', 'maths', 'blindfold', 'chess', 'chakra', 'chakras', 'neuro', 'mindset', 'motor', 'sensory', 'milestone', 'development', 'training', 'age', 'ages', 'umar', 'kya sikhate'],
                'weight' => 2,
                'title' => 'Programs & Age Groups',
                'answer' => "**Our Core Programs (Ages 2 to 18):**\n1. **Brain Optimization (3, 6 & 12-Month Tracks)** — Mid Brain Activation, Blindfold Chess & Recognition, Vedic Maths Tricks, NLP Techniques, Seven Chakras Balance, Intuition Power & Certification (Online Mon/Wed/Thu/Fri 5:00–6:30 PM + Sunday Offline Mega Class).\n2. **DMIT Assessment** — Scientific thumb-print brain & multiple intelligence analysis (Report in 3–4 days).\n3. **Photographic Memory & Quantum Speed Reading** *(Ages 6–16)* — Visual-spatial recall & eye-tracking fluency.\n4. **Early Child Development & Motor Care** *(Ages 2–12)* — 1-on-1 pediatric evaluation & motor-coordination by Dr. Mahesh Sahu (PT).\n5. **Sensory & Milestone Support** *(Ages 2–15)* — Individualized neuro-developmental therapy & parent coaching.",
                'suggestions' => ['Plans & Fees', 'About DMIT', 'How We Work'],
            ],
            [
                'id' => 'how_we_do',
                'keywords' => ['how', 'kaise', 'process', 'work', 'works', 'step', 'steps', 'journey', 'start', 'begin', 'onboard', 'evaluate', 'evaluation', 'progress', 'review', '1-on-1', 'group'],
                'weight' => 2,
                'title' => 'How We Work (3-Step Journey)',
                'answer' => "**How Your Child's Journey Works:**\n1. **Step 1 — Baseline Observation (Free, 30 mins):** A calm 1-on-1 session with Dr. Mahesh Sahu to observe attention span, memory style, sensory processing, and motor coordination.\n2. **Step 2 — Personalized Track:** Placement in an age-matched small cognitive batch (4–6 kids) or 1-on-1 pediatric developmental sessions.\n3. **Step 3 — Parent Progress Reviews:** Bi-weekly parent check-ins with practical home mindfulness and focus habits to reinforce gains.",
                'suggestions' => ['Book Free Assessment', 'Plans & Fees', 'FAQs'],
            ],
            [
                'id' => 'about',
                'keywords' => ['about', 'dr', 'doctor', 'mahesh', 'sahu', 'founder', 'specialist', 'who', 'kaun', 'pillar', 'pillars', 'mindfulness', 'focus', 'creativity', 'holistic', 'experience', 'rating', 'talent gurukul', 'story'],
                'weight' => 2,
                'title' => 'About Us & Dr. Mahesh Sahu (PT)',
                'answer' => "**About Medhaversum Gurukulam (Talent Gurukul):**\n• **Motto:** *\"A Universe of Infinite Potential\"* (हर मन में एक नया ब्रह्मांड।)\n• **Founder & Clinical Director:** **Dr. Mahesh Sahu (PT)**, bringing **20+ years** of clinical experience in pediatric physiotherapy, neuro-sensory rehabilitation, and cognitive coaching (rated **4.9 / 5** by Indore families).\n• **Four Core Pillars:** Mindfulness & Emotional Calm, Deep Focus & Attention, Creativity & Visual Recall, and Holistic Motor & Milestone Care.",
                'suggestions' => ['Programs & Ages', 'How We Work', 'Contact & Timings'],
            ],
            [
                'id' => 'policies',
                'keywords' => ['policy', 'policies', 'privacy', 'terms', 'condition', 'conditions', 'disclaimer', 'clinical', 'data', 'consent', 'reschedule', 'refund', 'conduct', 'rules'],
                'weight' => 2,
                'title' => 'Privacy Policy, Terms & Clinical Disclaimer',
                'answer' => "**Policies, Terms & Clinical Disclaimer Summary:**\n• **Privacy Policy:** We collect only essential intake details (parent name, phone/WhatsApp, child's age, learning notes). We never sell or share data, and classroom photos/videos are taken only with explicit written parent consent.\n• **Terms & Conditions:** Batch placement follows the free baseline assessment. For 1-on-1 appointments, please give **24-hour notice** to reschedule without losing a session credit. Fees are shared transparently before enrollment.\n• **Clinical Disclaimer:** Cognitive programs are educational skill-building tracks; Dr. Sahu's developmental evaluations are within pediatric physiotherapy scope and do not replace emergency medical or psychiatric care.\n\nYou can read the full document on our **Privacy Policy & Terms** page (`/policies`).",
                'suggestions' => ['FAQs', 'Contact & Timings', 'Book Free Assessment'],
            ],
            [
                'id' => 'faqs',
                'keywords' => ['faq', 'faqs', 'question', 'questions', 'result', 'results', 'effective', 'safe', 'school', 'homework', 'sawal'],
                'weight' => 1,
                'title' => 'Frequently Asked Questions',
                'answer' => "**Top Parent FAQs:**\n• **Ideal Age:** 5–16 yrs for Midbrain & Memory; 2 yrs+ for Early Developmental & Motor Care.\n• **Is the first assessment really free?** Yes — 30 minutes with zero fee or obligation.\n• **School Schedule:** Afternoon, evening, and Saturday batches (9 AM – 8 PM) ensure children never miss school.\n• **When are changes visible?** Most families notice better homework sitting tolerance and calm focus within **4–6 weeks**, with deeper recall over the **12-week** cycle.\n\nVisit our **FAQs** page (`/faqs`) for all questions & search.",
                'suggestions' => ['Programs & Ages', 'Plans & Fees', 'Book Free Assessment'],
            ],
            [
                'id' => 'protocols',
                'keywords' => ['protocol', 'protocols', 'rule', 'rules', 'attendance', 'punctuality', '10 minutes', 'leave', 'absent', 'non-refundable', 'refund', 'miss', 'missed', 'food', 'lunch', 'junk', 'dress', 't-shirt', 'lower', 'attire', 'clothes', 'participation', 'discipline'],
                'weight' => 4,
                'title' => '7 Official Gurukulam Protocols',
                'answer' => "**Medhaversum Gurukulam — 7 Official Protocols (Discipline Today... Success Tomorrow...):**\n1. **Attendance & Punctuality:** 100% attendance mandatory; arrive at least **10 minutes before** scheduled time.\n2. **Leave Policy:** Prior approval required at least **24 hours in advance** if absent.\n3. **Fees Policy:** Strictly **Non-Refundable** after free trial batches; retain your payment receipt as proof.\n4. **Miss Sessions:** Missed sessions rescheduled in special cases (fees not refunded or transferable).\n5. **Food Policy:** Bring **healthy lunch only** for classroom lunch break — strictly **no junk food**.\n6. **Dress Code:** Normal, relaxed-fit attire such as **lower & T-shirt**.\n7. **Participation:** Active participation in all activities is required.\n\nSee full details on our **Student Protocols** page (`/protocols`).",
                'suggestions' => ['Sunday Schedule', 'Plans & Fees', 'Contact & Timings'],
            ],
            [
                'id' => 'sunday_schedule',
                'keywords' => ['sunday', 'schedule', 'chart', 'exercise', 'geeta', 'trataka', 'tratak', 'nidra', 'sudarshan', 'surya namaskar', 'zumba', 'kabir', 'ramayan', 'galaxy', 'blindfold', 'card reading', 'colour reading', 'book reading', 'newspaper', 'screen time', 'mobile', 'irritated', 'stubborn', 'distract', 'stage fear'],
                'weight' => 3,
                'title' => '4-Sunday Offline Schedule & Blindfold Activities',
                'answer' => "**Monthly Sunday Offline Class Schedule & Holistic Activities (`/classes#sunday-schedule`):**\n• **1st Sunday:** Geeta Updesh, Om Chanting, Pranayama, Physical Activity, Story Telling, Moral/Memory Games → *Lunch* → Relaxation, Sitting Yoga, Trataka, Cool Down Yoga, Eye Exercise, Yoga Nidra.\n• **2nd Sunday:** Prayer / Kabir Ke Dohe, Mantras + Meditation, Surya Namaskar, Zumba, Introduction, Gaming → *Lunch* → Relaxation/Sunshine, Sudarshan Kriya, Eye Exercise, Quiz, Cool Down Yoga, Yoga Nidra.\n• **3rd Sunday:** Prayer / Ramayan, Seven Chakra Activation, Ashtang Yoga, Dance, Thought of the Day, Gaming → *Lunch* → Relaxing Yoga, Trataka, Brainwave Concentration, Eye Exercise, Free/Cool-Down Yoga, Yoga Nidra.\n• **4th Sunday:** Prayer / महामृत्युंजय मंत्र, Mantra & Om Chanting, Meditation, Yoga, Art & Craft, Joke of the Day → *Lunch* → Naam Jap, Sunshine, Galaxy Travelling / Yoga Nidra.\n• **Blindfold Activities & Habits:** Card Reading, Colour Reading, Book Reading & Newspaper Reading, plus screen-time/mobile addiction reduction, self-control & stage-fear removal!",
                'suggestions' => ['7 Student Protocols', 'Plans & Fees', 'Book Free Assessment'],
            ],
            [
                'id' => 'gallery',
                'keywords' => ['gallery', 'photo', 'photos', 'picture', 'pictures', 'image', 'images', 'upload', 'tasveer', 'album'],
                'weight' => 3,
                'title' => 'Photo Gallery',
                'answer' => "**Medhaversum Gurukulam Photo Gallery (`/gallery`):**\n• Browse photos from **Sunday Mega Classes**, **Blindfold Activities**, **Yoga & Meditation**, and **Summer Camp & Events**.\n• You can also upload new photos directly using the **Add Photo** button on `/gallery` (supports JPG, PNG, and WEBP up to 5 MB).",
                'suggestions' => ['Sunday Schedule', '7 Student Protocols', 'Book Free Assessment'],
            ],
            [
                'id' => 'blogs',
                'keywords' => ['blog', 'blogs', 'article', 'articles', 'post', 'posts', 'read', 'tips', 'parenting'],
                'weight' => 3,
                'title' => 'Gurukulam Blogs & Parenting Guides',
                'answer' => "**Medhaversum Gurukulam Blogs (`/blogs`):**\n• Read articles on reducing screen time & mobile addiction, Blindfold Activities, Yoga Nidra, Trataka, and child focus habits.\n• You can also publish new articles using the **Write Blog** button on `/blogs`.",
                'suggestions' => ['Photo Gallery', 'Sunday Schedule', 'Book Free Assessment'],
            ],
            [
                'id' => 'booking',
                'keywords' => ['book', 'booking', 'appointment', 'slot', 'register', 'enroll', 'admission', 'join', 'form'],
                'weight' => 2,
                'title' => 'Book a Free Assessment',
                'answer' => "**How to Book Your Free 30-Min Assessment:**\n• **Online:** Fill out the booking form on our **Contact & Book** page (`/contact`) or Home page (`/#book`) with parent name, child's age, phone/WhatsApp, and area of interest.\n• **Phone / WhatsApp:** Call or message **+91 98933 62477** (Mon–Sat, 09:00 AM – 08:00 PM).\n• **Walk-in:** 584-C / 562 Khatiwala Tank, Near Brilliant School, Indore.",
                'suggestions' => ['Contact & Timings', 'Programs & Ages', 'Plans & Fees'],
            ],
        ];

        $scored = [];
        foreach ($topics as $topic) {
            $score = 0;
            foreach ($topic['keywords'] as $kw) {
                if (str_contains($q, $kw)) {
                    $score += $topic['weight'];
                }
            }
            if ($score > 0) {
                $scored[] = ['score' => $score, 'topic' => $topic];
            }
        }

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);

        if (count($scored) === 0) {
            return [
                'reply' => "I'm the **Medhaversum Gurukulam AI Assistant**. I can answer anything about our center in Khatiwala Tank, Indore!\n\nTry asking about:\n• **Programs** (Midbrain Activation, Photographic Memory, Speed Reading, NLP, Child Development)\n• **Plans, Batches & Fees** (Free 30-min assessment, 4–6 kid batches, 1-on-1 care)\n• **Dr. Mahesh Sahu (PT)** & About Us\n• **How We Work** (3-step parent journey)\n• **Policies, Terms & Clinical Disclaimer**\n• **Contact Number (+91 98933 62477), Address & Timings**",
                'suggestions' => ['Programs & Ages', 'Plans & Fees', 'Contact & Timings', 'Policies & Terms'],
            ];
        }

        // If user asked a multi-topic question, combine top 2 matching topics cleanly
        $topTopics = array_slice($scored, 0, count($scored) > 1 && $scored[1]['score'] >= 2 ? 2 : 1);
        $answers = array_map(fn ($item) => $item['topic']['answer'], $topTopics);

        return [
            'reply' => implode("\n\n---\n\n", $answers),
            'suggestions' => $topTopics[0]['topic']['suggestions'],
        ];
    }

    private function askGemini(string $userMessage, string $apiKey): ?string
    {
        $systemPrompt = <<<PROMPT
You are the helpful, warm, concise AI Assistant for Medhaversum Gurukulam (Talent Gurukul), a cognitive training and child development center at 584-C / 562 Khatiwala Tank, Near Brilliant School, Indore, MP 452001.
Key facts:
- Motto: "A Universe of Infinite Potential" (हर मन में एक नया ब्रह्मांड।)
- Founder & Lead Specialist: Dr. Mahesh Sahu (PT), 20+ years clinical experience in pediatric physiotherapy, neuro-sensory rehabilitation, and cognitive coaching. Rated 4.9/5.
- Contact & WhatsApp: +91 98933 62477 | Timings: Mon-Sat, 09:00 AM - 08:00 PM.
- Programs:
  1. Midbrain Activation (Ages 5-14): Montessori & Shichida-inspired sensory exercises for calm focus.
  2. Photographic Memory (Ages 6-16): Visual-spatial recall and mnemonics.
  3. Quantum Speed Reading (Ages 7-16): Guided eye-tracking & comprehension drills.
  4. Neuro-Linguistic & Mindset Coaching (Ages 8-18): Practical NLP habits for exam confidence.
  5. Early Child Development & Motor Care (Ages 2-12): Pediatric evaluation & motor guidance by Dr. Sahu.
  6. Sensory & Milestone Support (Ages 2-15): 1-on-1 neuro-developmental therapy & parent coaching.
- Plans/Batches/Fees: Free 30-minute baseline observation with Dr. Sahu (no obligation). Small cognitive batches of 4-6 kids (12-week foundation cycle; changes often noticed in 4-6 weeks). 1-on-1 developmental care. Fees are shared transparently after the free assessment.
- How We Work: 1) Baseline Observation (30 min), 2) Personalized Track, 3) Bi-weekly Parent Progress Reviews.
- Policies & Terms: Privacy (intake details only, never sold, media only with written parent consent), Terms (batch placement post-assessment, 24h notice for 1-on-1 rescheduling, calm conduct), Clinical Disclaimer (cognitive training is educational; developmental care is within pediatric physiotherapy scope and doesn't replace emergency medical/psychiatric care).
Answer the user's question accurately in English or Hinglish/Hindi matching their language, keeping it clear and parent-friendly.
PROMPT;

        try {
            $response = Http::timeout(10)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key={$apiKey}",
                [
                    'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
                    'contents' => [['role' => 'user', 'parts' => [['text' => $userMessage]]]],
                ]
            );

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text');
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    private function defaultSuggestions(): array
    {
        return ['Programs & Ages', 'Plans & Fees', 'Contact & Timings', 'Book Free Assessment'];
    }
}
