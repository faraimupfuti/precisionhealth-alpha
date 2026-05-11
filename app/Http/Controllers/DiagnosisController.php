<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DiagnosisController extends Controller
{
    private $apiKey = 'cmnlsaDgw7FTB0sVFZx2';
    private $apiUrl = 'https://serverless.roboflow.com/precisionhealth-skin-condition-classification/9';

    /**
     * Display the diagnosis form
     */
    public function index()
    {
        return view('diagnosis.index');
    }

    /**
     * Process the uploaded image and get diagnosis
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
            'patient_name' => 'nullable|string|max:255',
            'patient_age' => 'nullable|integer|min:1|max:150',
            'patient_gender' => 'nullable|in:male,female,other',
        ]);

        try {
            // Store the uploaded image
            $image = $request->file('image');
            $imagePath = $image->store('diagnoses', 'public');
            $fullPath = storage_path('app/public/' . $imagePath);

            // Convert image to base64
            $imageBase64 = base64_encode(file_get_contents($fullPath));

            // Call Roboflow API
            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded'
            ])->post($this->apiUrl, [
                'api_key' => $this->apiKey,
                'image' => $imageBase64
            ]);

            if (!$response->successful()) {
                throw new \Exception('API request failed: ' . $response->body());
            }

            $apiData = $response->json();
            
            // Get top predictions (sorted by confidence)
            $predictions = $this->getTopPredictions($apiData);

            // Get clinical information for each prediction
            $detailedPredictions = array_map(function($prediction) {
                return array_merge($prediction, [
                    'clinical_info' => $this->getClinicalInfo($prediction['class']),
                    'treatment' => $this->getTreatmentRecommendations($prediction['class'])
                ]);
            }, $predictions);

            // Prepare diagnosis data
            $diagnosisData = [
                'predictions' => $detailedPredictions,
                'image_path' => $imagePath,
                'patient_name' => $request->patient_name,
                'patient_age' => $request->patient_age,
                'patient_gender' => $request->patient_gender,
                'diagnosis_date' => now()->format('Y-m-d H:i:s'),
                'diagnosis_id' => 'DX-' . strtoupper(substr(md5(uniqid()), 0, 8))
            ];

            // Store in session for report generation
            session(['last_diagnosis' => $diagnosisData]);

            return view('diagnosis.results', $diagnosisData);

        } catch (\Exception $e) {
            Log::error('Diagnosis error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'An error occurred during analysis. Please try again.']);
        }
    }

    /**
     * Get top predictions from API response
     */
    private function getTopPredictions($apiData, $limit = 3)
    {
        if (!isset($apiData['predictions']) || empty($apiData['predictions'])) {
            return [];
        }

        $predictions = $apiData['predictions'];
        
        // Sort by confidence descending
        usort($predictions, function($a, $b) {
            return ($b['confidence'] ?? 0) <=> ($a['confidence'] ?? 0);
        });

        // Take top predictions
        return array_slice($predictions, 0, $limit);
    }

    /**
     * Get clinical information for a condition
     */
    private function getClinicalInfo($condition)
    {
        $clinicalDatabase = [
            'melanoma' => [
                'name' => 'Melanoma',
                'description' => 'Melanoma is the most serious type of skin cancer, developing from melanocytes (pigment-producing cells). It can appear as a new spot or an existing mole that changes in size, shape, or color.',
                'symptoms' => [
                    'Asymmetrical mole or lesion',
                    'Border irregularity',
                    'Color variation (multiple shades)',
                    'Diameter larger than 6mm',
                    'Evolving size, shape, or color'
                ],
                'risk_factors' => [
                    'Excessive UV exposure',
                    'Fair skin, light hair, light eyes',
                    'History of sunburns',
                    'Family history of melanoma',
                    'Multiple or atypical moles',
                    'Weakened immune system'
                ],
                'severity' => 'CRITICAL',
                'urgency' => 'IMMEDIATE SPECIALIST REFERRAL REQUIRED'
            ],
            'basal_cell_carcinoma' => [
                'name' => 'Basal Cell Carcinoma (BCC)',
                'description' => 'Basal cell carcinoma is the most common type of skin cancer. It begins in the basal cells and typically appears in sun-exposed areas. While rarely life-threatening, it requires treatment.',
                'symptoms' => [
                    'Pearly or waxy bump',
                    'Flat, flesh-colored or brown scar-like lesion',
                    'Bleeding or scabbing sore that heals and returns',
                    'Pink growth with raised edges'
                ],
                'risk_factors' => [
                    'Chronic sun exposure',
                    'Fair complexion',
                    'Age over 50',
                    'Male gender',
                    'History of radiation therapy',
                    'Exposure to arsenic'
                ],
                'severity' => 'HIGH',
                'urgency' => 'Dermatologist consultation within 2-4 weeks'
            ],
            'actinickeratosis' => [
                'name' => 'Actinic Keratosis',
                'description' => 'Actinic keratosis is a rough, scaly patch on the skin caused by years of sun exposure. It is considered precancerous and can develop into squamous cell carcinoma if left untreated.',
                'symptoms' => [
                    'Rough, dry, scaly patch (often <1 inch)',
                    'Flat to slightly raised',
                    'Color variations (pink, red, brown)',
                    'Itching or burning sensation',
                    'Crusty or bleeding in some cases'
                ],
                'risk_factors' => [
                    'Age over 40',
                    'Frequent sun exposure',
                    'Fair skin, blonde/red hair',
                    'History of sunburns',
                    'Geographic location (closer to equator)',
                    'Weakened immune system'
                ],
                'severity' => 'MODERATE',
                'urgency' => 'Dermatologist evaluation recommended within 1-2 months'
            ],
            'acne' => [
                'name' => 'Acne Vulgaris',
                'description' => 'Acne is a common skin condition that occurs when hair follicles become clogged with oil and dead skin cells, leading to whiteheads, blackheads, and pimples.',
                'symptoms' => [
                    'Whiteheads (closed plugged pores)',
                    'Blackheads (open plugged pores)',
                    'Papules (small red, tender bumps)',
                    'Pustules (pimples with pus)',
                    'Nodules (large, painful lumps beneath skin)',
                    'Cystic lesions (painful, pus-filled lumps)'
                ],
                'risk_factors' => [
                    'Hormonal changes (puberty, menstruation)',
                    'Family history',
                    'Certain medications',
                    'High stress levels',
                    'Diet (high glycemic foods, dairy)',
                    'Friction or pressure on skin'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Dermatologist if over-the-counter treatments fail after 2-3 months'
            ],
            'acnevulgaris' => [
                'name' => 'Acne Vulgaris',
                'description' => 'Acne vulgaris is the medical term for common acne, a chronic inflammatory condition of the pilosebaceous units affecting adolescents and adults.',
                'symptoms' => [
                    'Comedones (blackheads and whiteheads)',
                    'Inflammatory papules and pustules',
                    'Nodules and cysts in severe cases',
                    'Post-inflammatory hyperpigmentation',
                    'Scarring in chronic cases'
                ],
                'risk_factors' => [
                    'Hormonal fluctuations',
                    'Genetic predisposition',
                    'Stress',
                    'Certain cosmetics',
                    'Medications (corticosteroids, lithium)',
                    'Polycystic ovary syndrome (PCOS)'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Consult dermatologist for persistent or severe cases'
            ],
            'eczema' => [
                'name' => 'Eczema (Atopic Dermatitis)',
                'description' => 'Eczema is a chronic condition that causes the skin to become itchy, red, dry, and cracked. It is most common in children but can occur at any age.',
                'symptoms' => [
                    'Dry, sensitive skin',
                    'Intense itching',
                    'Red to brownish-gray patches',
                    'Small, raised bumps that may leak fluid',
                    'Thickened, cracked, scaly skin',
                    'Raw, sensitive skin from scratching'
                ],
                'risk_factors' => [
                    'Family history of eczema, asthma, or hay fever',
                    'Environmental allergens',
                    'Stress',
                    'Certain soaps and detergents',
                    'Cold, dry weather',
                    'Food allergies (in some cases)'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Dermatologist if severe or not responding to moisturizers'
            ],
            'Atopic Dermatitis' => [
                'name' => 'Atopic Dermatitis',
                'description' => 'Atopic dermatitis is a chronic inflammatory skin condition characterized by itchy, inflamed skin. It often starts in childhood and may persist into adulthood.',
                'symptoms' => [
                    'Itchy, inflamed skin',
                    'Dry, scaly patches',
                    'Redness and swelling',
                    'Oozing and crusting in acute phase',
                    'Lichenification (thickened skin) in chronic phase',
                    'Flexural involvement (elbows, knees)'
                ],
                'risk_factors' => [
                    'Personal or family history of atopy',
                    'Early childhood onset',
                    'Urban environment',
                    'Climate extremes',
                    'Genetic mutations (filaggrin gene)',
                    'Immune system dysfunction'
                ],
                'severity' => 'MODERATE',
                'urgency' => 'Dermatologist for management and control strategies'
            ],
            'Contact Dermatitis' => [
                'name' => 'Contact Dermatitis',
                'description' => 'Contact dermatitis is a red, itchy rash caused by direct contact with a substance or an allergic reaction to it. It can be irritant or allergic in nature.',
                'symptoms' => [
                    'Red, itchy rash',
                    'Dry, cracked, scaly skin',
                    'Bumps and blisters',
                    'Swelling and burning',
                    'Tenderness',
                    'Rash limited to contact area'
                ],
                'risk_factors' => [
                    'Exposure to irritants (soaps, solvents)',
                    'Exposure to allergens (nickel, latex, fragrances)',
                    'Occupational exposures',
                    'History of atopic dermatitis',
                    'Repeated hand washing',
                    'Certain professions (healthcare, cleaning, hairdressing)'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Identify and avoid trigger; dermatologist if persistent'
            ],
            'allergic_contact_dermatitis' => [
                'name' => 'Allergic Contact Dermatitis',
                'description' => 'Allergic contact dermatitis is a delayed hypersensitivity reaction that occurs when the skin comes into contact with an allergen, causing an immune response.',
                'symptoms' => [
                    'Itchy, red rash at contact site',
                    'Blisters or bumps',
                    'Dry, flaky skin',
                    'Burning sensation',
                    'Rash may spread beyond contact area',
                    'Symptoms appear 24-48 hours after exposure'
                ],
                'risk_factors' => [
                    'History of allergies',
                    'Occupational exposure to allergens',
                    'Genetic predisposition',
                    'Previous sensitization',
                    'Common allergens: nickel, fragrances, preservatives, rubber',
                    'Broken skin barrier'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Patch testing to identify allergen; dermatologist referral'
            ],
            'Seborrheic Dermatitis' => [
                'name' => 'Seborrheic Dermatitis',
                'description' => 'Seborrheic dermatitis is a common skin condition that mainly affects the scalp, causing scaly patches, red skin, and stubborn dandruff. It can also affect oily areas of the body.',
                'symptoms' => [
                    'Flaky, white to yellowish scales',
                    'Red, inflamed skin',
                    'Greasy, oily appearance',
                    'Itching or burning',
                    'Affects scalp, face, chest, back',
                    'Dandruff (when on scalp)'
                ],
                'risk_factors' => [
                    'Male gender',
                    'Neurological conditions (Parkinson\'s)',
                    'Weakened immune system (HIV/AIDS)',
                    'Stress',
                    'Cold, dry weather',
                    'Malassezia yeast overgrowth'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Dermatologist if severe or not responding to medicated shampoos'
            ],
            'rosacea' => [
                'name' => 'Rosacea',
                'description' => 'Rosacea is a chronic inflammatory skin condition that primarily affects the face, causing redness, visible blood vessels, and sometimes acne-like bumps.',
                'symptoms' => [
                    'Facial redness (flushing)',
                    'Visible blood vessels',
                    'Swollen red bumps',
                    'Eye irritation (ocular rosacea)',
                    'Thickened skin (especially nose)',
                    'Burning or stinging sensation'
                ],
                'risk_factors' => [
                    'Fair skin',
                    'Age 30-50',
                    'Female gender',
                    'Family history',
                    'Smoking',
                    'Triggers: sun, stress, hot drinks, spicy food, alcohol'
                ],
                'severity' => 'MODERATE',
                'urgency' => 'Dermatologist for diagnosis and management plan'
            ],
            'folliculitis' => [
                'name' => 'Folliculitis',
                'description' => 'Folliculitis is an inflammation or infection of the hair follicles, appearing as small red bumps or white-headed pimples around hair follicles.',
                'symptoms' => [
                    'Small red bumps or pustules',
                    'Itching or tenderness',
                    'Clusters around hair follicles',
                    'Pus-filled blisters that crust over',
                    'Pain or burning',
                    'Affects hairy areas: scalp, face, chest, back, legs'
                ],
                'risk_factors' => [
                    'Shaving, waxing, or plucking',
                    'Tight clothing',
                    'Hot tub or pool use',
                    'Excessive sweating',
                    'Skin conditions (acne, dermatitis)',
                    'Weakened immune system',
                    'Diabetes'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Self-care usually sufficient; see doctor if widespread or persistent'
            ],
            'keloid' => [
                'name' => 'Keloid',
                'description' => 'A keloid is a raised overgrowth of scar tissue that occurs at the site of a skin injury. The scar extends beyond the original wound boundary and can continue to grow.',
                'symptoms' => [
                    'Raised, thick scar tissue',
                    'Pink, red, or purple color initially',
                    'Darker than surrounding skin',
                    'Itching or tenderness',
                    'Continues to grow over time',
                    'Firm, rubbery texture'
                ],
                'risk_factors' => [
                    'Darker skin pigmentation',
                    'Age 10-30 most common',
                    'Family history',
                    'Previous keloid formation',
                    'Certain locations (chest, shoulders, earlobes)',
                    'Trauma, surgery, piercings, acne'
                ],
                'severity' => 'LOW',
                'urgency' => 'Cosmetic concern; dermatologist or plastic surgeon consultation optional'
            ],
            'scabies' => [
                'name' => 'Scabies',
                'description' => 'Scabies is a highly contagious skin infestation caused by the Sarcoptes scabiei mite. It causes intense itching and a pimple-like rash.',
                'symptoms' => [
                    'Intense itching (worse at night)',
                    'Pimple-like rash',
                    'Small blisters or scales',
                    'Burrow tracks (thin, irregular lines)',
                    'Sores from scratching',
                    'Common sites: finger webs, wrists, elbows, armpits, waist, genitals'
                ],
                'risk_factors' => [
                    'Close physical contact',
                    'Crowded living conditions',
                    'Sexual contact',
                    'Institutional settings (nursing homes, prisons)',
                    'Weakened immune system',
                    'Poor hygiene (though anyone can get scabies)'
                ],
                'severity' => 'MODERATE',
                'urgency' => 'Immediate medical attention; highly contagious, requires treatment'
            ],
            'vitiligo' => [
                'name' => 'Vitiligo',
                'description' => 'Vitiligo is an autoimmune condition that causes loss of skin pigmentation, resulting in white patches on the skin. It occurs when melanocytes are destroyed.',
                'symptoms' => [
                    'White patches of skin',
                    'Premature whitening of scalp/facial hair',
                    'Loss of color in oral mucosa',
                    'Color loss in eyes (retina)',
                    'Patches most common on sun-exposed areas',
                    'Symmetrical distribution in many cases'
                ],
                'risk_factors' => [
                    'Family history',
                    'Autoimmune diseases (thyroid, type 1 diabetes)',
                    'Certain genes',
                    'Triggering event (stress, sunburn, chemical exposure)',
                    'All skin types affected, more noticeable in darker skin'
                ],
                'severity' => 'LOW',
                'urgency' => 'Dermatologist for diagnosis and treatment options; primarily cosmetic'
            ],
            'urticaria' => [
                'name' => 'Urticaria (Hives)',
                'description' => 'Urticaria, commonly known as hives, is a skin reaction characterized by raised, itchy welts. It can be acute (lasting <6 weeks) or chronic (lasting >6 weeks).',
                'symptoms' => [
                    'Raised, red or skin-colored welts',
                    'Intense itching',
                    'Welts vary in size and shape',
                    'Blanch when pressed',
                    'Individual welts last <24 hours but new ones appear',
                    'Angioedema (deeper swelling) in some cases'
                ],
                'risk_factors' => [
                    'Allergic triggers (foods, medications)',
                    'Infections',
                    'Physical stimuli (cold, heat, pressure)',
                    'Stress',
                    'Autoimmune conditions',
                    'Chronic urticaria often has no identifiable cause'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Emergency if breathing difficulty; otherwise dermatologist if chronic'
            ],
            'urticaria_pigmentosa' => [
                'name' => 'Urticaria Pigmentosa (Mastocytosis)',
                'description' => 'Urticaria pigmentosa is the most common form of cutaneous mastocytosis, characterized by brown patches that urticate (form hives) when rubbed (Darier\'s sign).',
                'symptoms' => [
                    'Small brown to reddish-brown macules/papules',
                    'Positive Darier\'s sign (urtication when stroked)',
                    'Itching',
                    'Blistering in infants',
                    'Flushing episodes',
                    'Rarely: systemic symptoms (diarrhea, headache)'
                ],
                'risk_factors' => [
                    'Most common in infancy/early childhood',
                    'Often spontaneously resolves by puberty',
                    'Adult onset may indicate systemic involvement',
                    'Genetic factors',
                    'Triggers: friction, hot baths, medications'
                ],
                'severity' => 'LOW-MODERATE',
                'urgency' => 'Dermatologist for diagnosis; consider systemic evaluation in adults'
            ],
            'Tinea Corporis' => [
                'name' => 'Tinea Corporis (Ringworm)',
                'description' => 'Tinea corporis is a fungal infection of the skin on the body (excluding scalp, groin, hands, feet). It presents as ring-shaped, scaly patches.',
                'symptoms' => [
                    'Ring-shaped rash with raised edges',
                    'Clear or scaly center',
                    'Red, itchy, scaly patches',
                    'Circular or irregular shape',
                    'Expanding borders',
                    'May have multiple rings'
                ],
                'risk_factors' => [
                    'Warm, humid climate',
                    'Close contact with infected person/animal',
                    'Sharing personal items (towels, clothing)',
                    'Contact sports (wrestling)',
                    'Weakened immune system',
                    'Excessive sweating'
                ],
                'severity' => 'LOW',
                'urgency' => 'Over-the-counter antifungals; dermatologist if extensive or not responding'
            ],
            'xanthomas' => [
                'name' => 'Xanthomas',
                'description' => 'Xanthomas are deposits of lipid-laden macrophages in the skin, often indicating underlying lipid metabolism disorders. They appear as yellowish bumps or plaques.',
                'symptoms' => [
                    'Yellowish, soft bumps or plaques',
                    'Found on eyelids, joints, tendons, buttocks',
                    'Usually painless',
                    'Xanthelasma (around eyelids)',
                    'Tuberous xanthomas (on joints)',
                    'Tendinous xanthomas (on tendons)'
                ],
                'risk_factors' => [
                    'High cholesterol',
                    'High triglycerides',
                    'Diabetes mellitus',
                    'Hypothyroidism',
                    'Liver disease',
                    'Genetic lipid disorders',
                    'Obesity'
                ],
                'severity' => 'MODERATE',
                'urgency' => 'Internal medicine/endocrinology referral; indicates lipid disorder'
            ],
            'xerodermapigmentosum' => [
                'name' => 'Xeroderma Pigmentosum',
                'description' => 'Xeroderma pigmentosum is a rare genetic disorder characterized by extreme sensitivity to UV light and a high risk of skin cancers. It results from defective DNA repair.',
                'symptoms' => [
                    'Severe sunburn after minimal sun exposure',
                    'Freckling in sun-exposed areas by age 2',
                    'Dry, scaling skin',
                    'Irregular pigmentation',
                    'Multiple skin cancers at young age',
                    'Eye problems (photophobia, corneal scarring)',
                    'Neurological problems in some cases'
                ],
                'risk_factors' => [
                    'Autosomal recessive inheritance',
                    'Consanguineous parents',
                    'Specific genetic mutations (XPA-XPG genes)',
                    'Higher prevalence in Japan, North Africa, Middle East',
                    'Affects all ethnicities'
                ],
                'severity' => 'CRITICAL',
                'urgency' => 'Immediate genetic counseling and dermatology/oncology management'
            ]
        ];

        // Normalize condition name for lookup
        $normalizedCondition = strtolower(str_replace([' ', '-', '_'], '', $condition));
        
        foreach ($clinicalDatabase as $key => $info) {
            $normalizedKey = strtolower(str_replace([' ', '-', '_'], '', $key));
            if ($normalizedKey === $normalizedCondition) {
                return $info;
            }
        }

        return [
            'name' => $condition,
            'description' => 'Clinical information for this condition is being compiled. Please consult a dermatologist for detailed information.',
            'symptoms' => ['Consult healthcare provider for specific symptoms'],
            'risk_factors' => ['Individual assessment required'],
            'severity' => 'UNKNOWN',
            'urgency' => 'Consult a dermatologist for proper evaluation'
        ];
    }

    /**
     * Get treatment recommendations for a condition
     */
    private function getTreatmentRecommendations($condition)
    {
        $treatments = [
            'melanoma' => [
                'immediate_action' => 'URGENT: Immediate referral to dermatology oncologist required',
                'primary_treatment' => [
                    'Surgical excision with wide margins',
                    'Sentinel lymph node biopsy',
                    'Immunotherapy (pembrolizumab, nivolumab for advanced cases)',
                    'Targeted therapy (BRAF/MEK inhibitors if mutation present)',
                    'Radiation therapy (in select cases)'
                ],
                'follow_up' => [
                    'Lifelong monitoring every 3-12 months',
                    'Full body skin examinations',
                    'Imaging studies as indicated',
                    'Patient education on self-examination'
                ],
                'lifestyle' => [
                    'Strict sun protection (SPF 50+, reapply every 2 hours)',
                    'Avoid tanning beds completely',
                    'Protective clothing and shade',
                    'Monthly self-skin checks using ABCDE method'
                ],
                'specialist_referral' => 'REQUIRED: Surgical oncologist, Dermatology oncologist'
            ],
            'basal_cell_carcinoma' => [
                'immediate_action' => 'Schedule dermatologist appointment within 2-4 weeks',
                'primary_treatment' => [
                    'Mohs micrographic surgery (preferred for facial lesions)',
                    'Surgical excision',
                    'Electrodesiccation and curettage',
                    'Cryotherapy (for small, low-risk lesions)',
                    'Topical chemotherapy (5-fluorouracil, imiquimod)',
                    'Photodynamic therapy',
                    'Vismodegib or sonidegib (for advanced/metastatic cases)'
                ],
                'follow_up' => [
                    'Skin checks every 6-12 months',
                    'Monitor for recurrence at excision site',
                    'Watch for new lesions'
                ],
                'lifestyle' => [
                    'Daily sun protection (SPF 30+)',
                    'Avoid peak sun hours (10 AM - 4 PM)',
                    'Wear protective clothing, wide-brimmed hats',
                    'Regular skin self-examinations'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist or dermatologic surgeon'
            ],
            'actinickeratosis' => [
                'immediate_action' => 'Schedule dermatologist evaluation within 1-2 months',
                'primary_treatment' => [
                    'Cryotherapy (liquid nitrogen) - most common',
                    'Topical 5-fluorouracil cream (2-5% for 2-4 weeks)',
                    'Topical imiquimod cream (3.75% or 5%)',
                    'Topical diclofenac gel',
                    'Photodynamic therapy with aminolevulinic acid',
                    'Chemical peels',
                    'Laser resurfacing'
                ],
                'follow_up' => [
                    'Annual full-body skin examination',
                    'Monitor treated areas for recurrence',
                    'Watch for transformation to SCC (5-10% risk)'
                ],
                'lifestyle' => [
                    'Daily broad-spectrum sunscreen (SPF 30+ minimum)',
                    'Sun-protective clothing',
                    'Avoid midday sun exposure',
                    'Monthly skin self-checks'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist'
            ],
            'acne' => [
                'immediate_action' => 'Start over-the-counter treatment; see dermatologist if severe or persistent',
                'primary_treatment' => [
                    'Topical retinoids (tretinoin, adapalene)',
                    'Topical benzoyl peroxide',
                    'Topical antibiotics (clindamycin, erythromycin)',
                    'Oral antibiotics (doxycycline, minocycline) for moderate-severe',
                    'Oral isotretinoin (Accutane) for severe, scarring acne',
                    'Hormonal therapy (spironolactone, oral contraceptives) for women',
                    'Salicylic acid cleansers'
                ],
                'follow_up' => [
                    'Re-evaluate after 8-12 weeks of treatment',
                    'Adjust therapy based on response',
                    'Monitor for side effects (especially with isotretinoin)'
                ],
                'lifestyle' => [
                    'Gentle cleansing twice daily',
                    'Avoid picking or squeezing lesions',
                    'Oil-free, non-comedogenic cosmetics',
                    'Consider dietary modifications (reduce high glycemic foods, dairy)'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist if moderate-severe or not responding to OTC'
            ],
            'acnevulgaris' => [
                'immediate_action' => 'Start treatment regimen; dermatologist for persistent cases',
                'primary_treatment' => [
                    'Combination topical therapy (retinoid + benzoyl peroxide or antibiotic)',
                    'Oral antibiotics (tetracyclines) for inflammatory acne',
                    'Oral isotretinoin for severe, nodular, or scarring acne',
                    'Hormonal therapy for women with hormonal acne',
                    'Intralesional corticosteroids for nodules/cysts',
                    'Chemical peels or laser therapy for scarring'
                ],
                'follow_up' => [
                    'Monthly follow-ups during isotretinoin therapy',
                    'Pregnancy testing for women on isotretinoin',
                    'Monitor lipids and liver function on isotretinoin',
                    'Maintenance therapy to prevent relapse'
                ],
                'lifestyle' => [
                    'Consistent skincare routine',
                    'Stress management',
                    'Avoid comedogenic products',
                    'Consider low glycemic diet'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist for comprehensive management'
            ],
            'eczema' => [
                'immediate_action' => 'Start moisturizer regimen; see dermatologist if severe or infected',
                'primary_treatment' => [
                    'Emollients and moisturizers (multiple times daily)',
                    'Topical corticosteroids (hydrocortisone 1% for mild, stronger for severe)',
                    'Topical calcineurin inhibitors (tacrolimus, pimecrolimus)',
                    'Topical PDE4 inhibitor (crisaborole)',
                    'Systemic immunosuppressants for severe cases (cyclosporine, methotrexate)',
                    'Biologics (dupilumab) for moderate-severe atopic dermatitis',
                    'JAK inhibitors (upadacitinib, abrocitinib)',
                    'Wet wrap therapy for acute flares'
                ],
                'follow_up' => [
                    'Regular dermatology follow-ups',
                    'Adjust treatment based on severity',
                    'Monitor for infections (especially staph)'
                ],
                'lifestyle' => [
                    'Identify and avoid triggers',
                    'Lukewarm baths, limit to 10 minutes',
                    'Fragrance-free, hypoallergenic products',
                    'Cotton clothing, avoid wool',
                    'Humidifier in dry climates',
                    'Stress management'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist and possibly allergist'
            ],
            'Atopic Dermatitis' => [
                'immediate_action' => 'Initiate barrier repair and anti-inflammatory therapy',
                'primary_treatment' => [
                    'Intensive moisturization with ceramide-containing products',
                    'Topical corticosteroids (stepwise approach by severity)',
                    'Topical calcineurin inhibitors for sensitive areas',
                    'Dupilumab (Dupixent) for moderate-severe cases',
                    'JAK inhibitors (upadacitinib, abrocitinib) for moderate-severe',
                    'Systemic corticosteroids (short-term only)',
                    'Phototherapy (narrowband UVB)',
                    'Antimicrobial therapy for secondary infections'
                ],
                'follow_up' => [
                    'Monthly to quarterly dermatology visits',
                    'Severity scoring (EASI, SCORAD)',
                    'Monitor growth in children on prolonged corticosteroids',
                    'Screen for complications (infections, sleep disturbance)'
                ],
                'lifestyle' => [
                    'Proactive moisturization routine',
                    'Bathing and immediate moisturizing (soak and seal)',
                    'Trigger avoidance (allergens, irritants)',
                    'Appropriate clothing choices',
                    'Environmental control (dust mites, humidity)'
                ],
                'specialist_referral' => 'REQUIRED: Dermatologist, consider allergist/immunologist'
            ],
            'Contact Dermatitis' => [
                'immediate_action' => 'Remove offending agent immediately; wash affected area',
                'primary_treatment' => [
                    'Identify and avoid causative agent',
                    'Topical corticosteroids (mid- to high-potency)',
                    'Oral corticosteroids for severe, widespread reactions',
                    'Antihistamines for itch relief',
                    'Cool compresses',
                    'Emollients and barrier creams',
                    'Patch testing to identify allergens'
                ],
                'follow_up' => [
                    'Resolve within 2-3 weeks with trigger avoidance',
                    'Patch testing 4-6 weeks after acute episode',
                    'Provide written list of allergens to avoid'
                ],
                'lifestyle' => [
                    'Wear protective gloves for exposures',
                    'Read product labels carefully',
                    'Use hypoallergenic, fragrance-free products',
                    'Barrier creams before exposure to irritants'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist for patch testing and management'
            ],
            'allergic_contact_dermatitis' => [
                'immediate_action' => 'Avoid suspected allergen; begin topical corticosteroids',
                'primary_treatment' => [
                    'Allergen avoidance (primary treatment)',
                    'Topical corticosteroids',
                    'Oral corticosteroids for severe cases',
                    'Patch testing to confirm allergen',
                    'Antihistamines for symptom relief',
                    'Emollients',
                    'Immunotherapy (in select cases)'
                ],
                'follow_up' => [
                    'Patch testing 4-6 weeks after resolution',
                    'Provide allergen avoidance list',
                    'Occupational counseling if work-related',
                    'Monitor for recurrence'
                ],
                'lifestyle' => [
                    'Strict allergen avoidance',
                    'Alternative product recommendations',
                    'Protective measures (gloves, barriers)',
                    'Medical alert for severe allergies'
                ],
                'specialist_referral' => 'REQUIRED: Dermatologist for patch testing'
            ],
            'Seborrheic Dermatitis' => [
                'immediate_action' => 'Start medicated shampoo; see dermatologist if severe',
                'primary_treatment' => [
                    'Medicated shampoos (ketoconazole 2%, selenium sulfide, zinc pyrithione)',
                    'Topical antifungals (ketoconazole, ciclopirox)',
                    'Topical corticosteroids (for flares, short-term)',
                    'Topical calcineurin inhibitors (for face, long-term)',
                    'Combination therapy for resistant cases',
                    'Antifungal creams or lotions for body'
                ],
                'follow_up' => [
                    'Maintenance therapy to prevent recurrence',
                    'Adjust treatment based on response',
                    'Monitor for secondary infection'
                ],
                'lifestyle' => [
                    'Regular shampooing (2-3 times weekly with medicated shampoo)',
                    'Gentle cleansing',
                    'Stress management',
                    'Adequate sleep',
                    'May worsen in cold, dry weather'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist if not responding to OTC treatments'
            ],
            'rosacea' => [
                'immediate_action' => 'Begin gentle skincare; avoid triggers; see dermatologist',
                'primary_treatment' => [
                    'Topical metronidazole or azelaic acid',
                    'Topical ivermectin',
                    'Oral antibiotics (doxycycline, minocycline) for inflammatory lesions',
                    'Oral isotretinoin for severe, refractory cases',
                    'Laser/light therapy (IPL, pulsed dye laser) for persistent redness',
                    'Brimonidine gel for persistent facial redness',
                    'Oxymetazoline cream for persistent facial erythema'
                ],
                'follow_up' => [
                    'Regular dermatology visits',
                    'Titrate therapy based on subtype and response',
                    'Monitor for ocular involvement',
                    'Long-term maintenance often needed'
                ],
                'lifestyle' => [
                    'Identify and avoid triggers (sun, stress, alcohol, spicy foods, hot drinks)',
                    'Daily sun protection (SPF 30+, physical blockers)',
                    'Gentle skincare (avoid harsh scrubs, astringents)',
                    'Keep skin diary to track triggers',
                    'Avoid extreme temperatures'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist; ophthalmologist if ocular symptoms'
            ],
            'folliculitis' => [
                'immediate_action' => 'Warm compresses; avoid shaving area; see doctor if persistent',
                'primary_treatment' => [
                    'Warm compresses several times daily',
                    'Antibacterial washes (benzoyl peroxide, chlorhexidine)',
                    'Topical antibiotics (mupirocin, clindamycin)',
                    'Oral antibiotics for extensive/deep folliculitis',
                    'Antifungal treatment if fungal (e.g., Malassezia folliculitis)',
                    'Incision and drainage for furuncles/abscesses'
                ],
                'follow_up' => [
                    'Usually resolves in 1-2 weeks',
                    'Re-evaluate if spreading or worsening',
                    'Culture if recurrent or not responding'
                ],
                'lifestyle' => [
                    'Avoid shaving or waxing during active infection',
                    'Clean razors, don\'t share',
                    'Loose-fitting clothing',
                    'Shower after sweating',
                    'Avoid hot tubs/pools until healed',
                    'Good hygiene practices'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist if recurrent or severe'
            ],
            'keloid' => [
                'immediate_action' => 'No urgent treatment; consult for cosmetic or symptomatic relief',
                'primary_treatment' => [
                    'Intralesional corticosteroid injections (triamcinolone)',
                    'Silicone gel sheets or silicone-based ointments',
                    'Cryotherapy',
                    'Laser therapy (pulsed dye laser, fractional laser)',
                    'Surgical excision (high recurrence risk, combine with other modalities)',
                    'Radiation therapy post-excision',
                    'Pressure therapy',
                    '5-fluorouracil injections',
                    'Combination therapies often most effective'
                ],
                'follow_up' => [
                    'Monthly injections typically needed',
                    'Monitor for recurrence after treatment',
                    'Long-term management often required'
                ],
                'lifestyle' => [
                    'Avoid elective piercings or tattoos',
                    'Early treatment of acne to prevent scarring',
                    'Gentle wound care',
                    'Sun protection of scars',
                    'Inform surgeons of keloid tendency'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist or plastic surgeon'
            ],
            'scabies' => [
                'immediate_action' => 'URGENT: See doctor immediately; highly contagious',
                'primary_treatment' => [
                    'Permethrin 5% cream (apply neck down, wash off after 8-14 hours)',
                    'Ivermectin oral (single dose, repeat in 1-2 weeks)',
                    'Crotamiton cream or lotion',
                    'Treat all household members and close contacts simultaneously',
                    'Antihistamines for itch',
                    'Topical corticosteroids for post-treatment inflammation',
                    'Treat secondary bacterial infections if present'
                ],
                'follow_up' => [
                    'Re-evaluation in 2-4 weeks',
                    'Repeat treatment if live mites still present',
                    'Itching may persist for 2-4 weeks after successful treatment'
                ],
                'lifestyle' => [
                    'Wash all clothing, bedding, towels in hot water (60°C)',
                    'Dry on hot cycle or dry clean',
                    'Items that can\'t be washed: seal in plastic bags for 72 hours',
                    'Vacuum furniture, carpets',
                    'Avoid close contact until treated',
                    'Notify recent close contacts'
                ],
                'specialist_referral' => 'REQUIRED: Immediate medical attention; infectious disease if crusted scabies'
            ],
            'vitiligo' => [
                'immediate_action' => 'No urgent treatment; consult dermatologist for diagnosis and options',
                'primary_treatment' => [
                    'Topical corticosteroids (for localized vitiligo)',
                    'Topical calcineurin inhibitors',
                    'Phototherapy (narrowband UVB - most effective)',
                    'PUVA therapy',
                    'Excimer laser',
                    'Topical JAK inhibitors (ruxolitinib)',
                    'Surgical options: skin grafting, melanocyte transplantation',
                    'Depigmentation (for extensive vitiligo)',
                    'Cosmetic camouflage'
                ],
                'follow_up' => [
                    'Regular monitoring of disease progression',
                    'Screen for associated autoimmune conditions',
                    'Long-term therapy usually required',
                    'Assess psychological impact'
                ],
                'lifestyle' => [
                    'Sun protection crucial (depigmented skin burns easily)',
                    'SPF 50+ on all exposed areas',
                    'Protective clothing',
                    'Camouflage makeup if desired',
                    'Psychological support/counseling',
                    'Patient education and support groups'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist, consider endocrinology screening'
            ],
            'urticaria' => [
                'immediate_action' => 'Identify and remove trigger; antihistamines; seek emergency care if breathing difficulty',
                'primary_treatment' => [
                    'Second-generation H1 antihistamines (cetirizine, loratadine, fexofenadine)',
                    'Increase antihistamine dose up to 4x if needed',
                    'Add H2 blocker (ranitidine, famotidine)',
                    'Leukotriene receptor antagonists (montelukast)',
                    'Omalizumab (for chronic spontaneous urticaria)',
                    'Cyclosporine for refractory cases',
                    'Systemic corticosteroids (short-term for acute severe cases)',
                    'Epinephrine for anaphylaxis'
                ],
                'follow_up' => [
                    'Acute: resolves in days to weeks',
                    'Chronic: follow-up every 3-6 months',
                    'Allergy testing if suspected triggers',
                    'Monitor response to therapy'
                ],
                'lifestyle' => [
                    'Trigger identification and avoidance',
                    'Keep symptom diary',
                    'Avoid aspirin, NSAIDs if they trigger symptoms',
                    'Stress management',
                    'Cool compresses for relief',
                    'Loose, lightweight clothing'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist or allergist for chronic urticaria'
            ],
            'urticaria_pigmentosa' => [
                'immediate_action' => 'Consult dermatologist; avoid mast cell degranulation triggers',
                'primary_treatment' => [
                    'Antihistamines (H1 and H2 blockers)',
                    'Topical corticosteroids for symptomatic relief',
                    'Phototherapy (narrowband UVB or PUVA)',
                    'Mast cell stabilizers (cromolyn sodium)',
                    'Leukotriene inhibitors',
                    'Avoid triggers (heat, friction, alcohol, NSAIDs, opioids)',
                    'For systemic mastocytosis: cytoreductive therapy, tyrosine kinase inhibitors'
                ],
                'follow_up' => [
                    'Pediatric cases: monitor, often spontaneous resolution by adolescence',
                    'Adult onset: screen for systemic mastocytosis',
                    'Baseline tryptase level',
                    'Bone marrow biopsy if systemic involvement suspected',
                    'Annual monitoring'
                ],
                'lifestyle' => [
                    'Avoid triggers that degranulate mast cells',
                    'No extreme temperature exposure',
                    'Inform medical providers before procedures',
                    'Carry antihistamines',
                    'Medical alert bracelet if severe',
                    'Epinephrine auto-injector if history of anaphylaxis'
                ],
                'specialist_referral' => 'REQUIRED: Dermatologist; hematology/oncology if systemic involvement'
            ],
            'Tinea Corporis' => [
                'immediate_action' => 'Start topical antifungal; see doctor if extensive or not improving',
                'primary_treatment' => [
                    'Topical antifungals (terbinafine, clotrimazole, miconazole)',
                    'Apply twice daily for 2-4 weeks',
                    'Oral antifungals for extensive or resistant cases (terbinafine, itraconazole, fluconazole)',
                    'Continue treatment for 1-2 weeks after lesions clear',
                    'Treat all affected areas simultaneously'
                ],
                'follow_up' => [
                    'Should improve in 1-2 weeks',
                    'Complete full course even if symptoms resolve',
                    'Re-evaluate if not responding after 2 weeks',
                    'KOH prep or fungal culture if diagnostic uncertainty'
                ],
                'lifestyle' => [
                    'Keep affected area clean and dry',
                    'Avoid sharing personal items',
                    'Wash towels, bedding, clothing in hot water',
                    'Treat pets if suspected source',
                    'Wear breathable fabrics',
                    'Avoid tight clothing'
                ],
                'specialist_referral' => 'RECOMMENDED: Dermatologist if extensive, recurrent, or not responding'
            ],
            'xanthomas' => [
                'immediate_action' => 'Urgent lipid panel and medical evaluation required',
                'primary_treatment' => [
                    'Treat underlying lipid disorder (primary goal)',
                    'Statins for hypercholesterolemia',
                    'Fibrates for hypertriglyceridemia',
                    'Dietary modifications (low fat, low cholesterol)',
                    'Surgical excision (cosmetic, may recur if lipids not controlled)',
                    'Laser therapy (CO2, Er:YAG)',
                    'Chemical cauterization (trichloroacetic acid)',
                    'Cryotherapy'
                ],
                'follow_up' => [
                    'Regular monitoring of lipid levels',
                    'Cardiovascular risk assessment',
                    'Screen for diabetes, thyroid disease',
                    'Family screening for inherited dyslipidemia',
                    'Monitor xanthoma size'
                ],
                'lifestyle' => [
                    'Low-fat, heart-healthy diet',
                    'Regular exercise',
                    'Weight management',
                    'Smoking cessation',
                    'Limit alcohol',
                    'Mediterranean diet often recommended'
                ],
                'specialist_referral' => 'REQUIRED: Endocrinology or lipidology for lipid management; cardiology for CV risk'
            ],
            'xerodermapigmentosum' => [
                'immediate_action' => 'CRITICAL: Immediate genetic counseling and strict photoprotection required',
                'primary_treatment' => [
                    'Strict photoprotection (UV-blocking windows, clothing, sunscreen SPF 50+)',
                    'Complete sun avoidance',
                    'UV-protective eyewear',
                    'Early detection and excision of skin cancers',
                    'Retinoids (oral isotretinoin) may reduce skin cancer incidence',
                    '5-fluorouracil for field treatment',
                    'Imiquimod for superficial cancers',
                    'Regular ophthalmologic care'
                ],
                'follow_up' => [
                    'Dermatology examination every 3-6 months',
                    'Full body skin checks',
                    'Ophthalmology every 6 months',
                    'Neurological assessment if XP variant',
                    'Excise suspicious lesions promptly',
                    'Genetic counseling for family planning'
                ],
                'lifestyle' => [
                    'Avoid ALL UV exposure (sunlight, fluorescent lights)',
                    'UV-protective film on windows',
                    'Outdoor activity only after sunset or with full protection',
                    'Special education accommodations',
                    'Psychological support',
                    'XP support groups and resources'
                ],
                'specialist_referral' => 'REQUIRED: Dermatology, Ophthalmology, Genetics, Oncology - multidisciplinary care essential'
            ]
        ];

        // Normalize condition name for lookup
        $normalizedCondition = strtolower(str_replace([' ', '-', '_'], '', $condition));
        
        foreach ($treatments as $key => $treatment) {
            $normalizedKey = strtolower(str_replace([' ', '-', '_'], '', $key));
            if ($normalizedKey === $normalizedCondition) {
                return $treatment;
            }
        }

        return [
            'immediate_action' => 'Consult a dermatologist for proper evaluation and treatment plan',
            'primary_treatment' => ['Professional medical assessment required'],
            'follow_up' => ['As directed by healthcare provider'],
            'lifestyle' => ['General sun protection recommended'],
            'specialist_referral' => 'RECOMMENDED: Dermatologist'
        ];
    }

    /**
     * Generate clinical report
     */
    public function report()
    {
        $diagnosis = session('last_diagnosis');
        
        if (!$diagnosis) {
            return redirect()->route('diagnosis.index')
                ->withErrors(['error' => 'No diagnosis data found. Please perform a new analysis.']);
        }

        return view('diagnosis.report', $diagnosis);
    }
}
