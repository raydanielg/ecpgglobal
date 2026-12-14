<?php

namespace Database\Seeders;

use App\Models\Policy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PolicySeeder extends Seeder
{
    /**
     * Seed the Legal & Corporate Policies Center content.
     */
    public function run(): void
    {
        foreach (self::policies() as $policy) {
            Policy::updateOrCreate(
                ['slug' => $policy['slug']],
                $policy + [
                    'status' => Policy::STATUS_PUBLISHED,
                    'published_at' => now(),
                    'last_reviewed_at' => now(),
                ]
            );
        }
    }

    public static function policies(): array
    {
        return [
            self::p(
                'terms-of-use',
                'Terms of Use',
                'terms',
                'Website Terms',
                'These terms govern the use of the ECPG GLOBAL website, operated by Xerin Logistics Limited within Xerin Group Limited. By accessing or using this website you accept these terms. This document is published for transparency and is subject to corporate legal review.',
                <<<'TEXT'
## Acceptance of Terms
By accessing this website you agree to be bound by these Terms of Use and by the policies referenced here, including our [Privacy Policy](/privacy-policy), [Cookie Policy](/cookie-policy) and [Acceptable Use Policy](/acceptable-use). If you do not agree with any part of these terms, please do not use this website.

## About ECPG GLOBAL
ECPG GLOBAL (E-Commerce, Courier and Postal Gateway) is a strategic trade infrastructure initiative developed by Xerin Logistics Limited, within Xerin Group Limited. The initiative combines specialised airport gateway infrastructure, digital technology and international logistics connectivity to support the evolution of cross-border commerce.

## Website Access
We aim to keep this website available and accurate, but access may be suspended, restricted or withdrawn at any time without notice for maintenance, security or operational reasons. You are responsible for making the arrangements necessary to access the website.

## Permitted Website Use
You may use this website to learn about the ECPG GLOBAL initiative, review corporate publications and make legitimate partnership, subscription or contact enquiries through the forms provided.

## Prohibited Activities
You must not misuse this website. Prohibited conduct includes, without limitation:
- Submitting false, misleading or fraudulent information through any form.
- Attempting unauthorised access to the website, its servers or connected systems.
- Introducing malware, conducting denial-of-service activity or probing for vulnerabilities.
- Harvesting or collecting information about other users, including email addresses.
- Using automated means to scrape, crawl or bulk-download content without written consent.
- Impersonating ECPG GLOBAL, Xerin Logistics Limited, Xerin Group Limited or their personnel.
- Any use that breaches applicable law or regulation.

## Intellectual Property
The ECPG GLOBAL name, logo, brand identity and all website content are the property of, or licensed to, Xerin Logistics Limited within Xerin Group Limited. They may not be reproduced or used without written permission. See our [Intellectual Property Policy](/intellectual-property).

## Third-Party Links
This website may link to external websites operated by third parties, including companies within Xerin Group Limited such as [www.xeringroup.com](https://www.xeringroup.com) and [www.xerinmarket.com](https://www.xerinmarket.com). We do not control and are not responsible for third-party content or practices.

## Accuracy of Information
Descriptions of gateway infrastructure, logistics capabilities, digital systems and connectivity refer to proposed, planned or developing concepts unless expressly stated otherwise. They do not represent operational services currently available. See our [Disclaimer](/disclaimer).

## Limitation of Liability
This website is provided "as is" without warranties of any kind. To the fullest extent permitted by applicable law, Xerin Logistics Limited and Xerin Group Limited accept no liability for any loss or damage arising from the use of, or inability to use, this website or its content.

## Changes to These Terms
We may revise these terms as the website and the initiative develop. Material changes will be reflected on this page with an updated revision date. Continued use of the website after changes take effect constitutes acceptance of the revised terms.

## Governing Law and Jurisdiction
These terms are intended to be governed by the laws of the United Republic of Tanzania, where Xerin Logistics Limited is established. The final governing-law and jurisdiction provisions are subject to confirmation through corporate legal review.

## Contact Information
Questions about these terms may be directed to [info@ecpgglobal.com](mailto:info@ecpgglobal.com) or through our [contact page](/contact).
TEXT,
                1
            ),

            self::p(
                'privacy-policy',
                'Privacy Policy',
                'privacy',
                'Privacy and Data Protection',
                'ECPG GLOBAL, a strategic initiative of Xerin Logistics Limited within Xerin Group Limited, respects your privacy. This notice explains what information we collect through this website, how we use it and the rights you have. It is subject to corporate legal review.',
                <<<'TEXT'
## Information We Collect
We collect only the information necessary to operate this website and respond to enquiries: details you submit through our forms, your communication preferences, and limited technical metadata required for security and spam prevention.

## Information Provided Voluntarily
When you subscribe to corporate updates, we collect your email address and your consent confirmation. You may withdraw this consent at any time through the [unsubscribe facility](/newsletter/unsubscribe).

## Partnership Enquiry Information
When you submit a partnership or contact enquiry, we collect the details you provide: your full name, company name, country, position, corporate email address, telephone number, area of interest and message, together with technical submission metadata (IP address and browser information) used for security, audit logging and spam prevention.

## How We Use Information
- To evaluate and respond to partnership, collaboration and contact requests.
- To send corporate updates where you have subscribed.
- To maintain the security, integrity and performance of this website.
We do not sell your information or share it with third parties for their marketing.

## Lawful Basis for Processing
Enquiry data is processed on the basis of your consent and our legitimate interest in developing the initiative and responding to you. Newsletter data is processed solely on your consent, which you may withdraw at any time.

## Information Sharing
Information is accessed only by authorised personnel within Xerin Logistics Limited and Xerin Group Limited involved in handling your enquiry or subscription. We do not disclose personal information to third parties except where required by law or where a service provider supports the website under appropriate safeguards.

## Data Retention
Personal data is retained only for as long as necessary for the purposes described in this policy, after which it is securely deleted or anonymised. Unsubscribed newsletter records are retained only to honour the unsubscription.

## Data Security
We apply appropriate technical and organisational measures to protect personal data against unauthorised access, loss or disclosure, including rate limiting, spam protection and access-restricted administration.

## International Data Transfers
As an internationally oriented initiative, information may be processed by systems or group personnel located outside your country. Where this occurs we apply safeguards appropriate to the nature of the data, consistent with the [Data Protection Policy](/data-protection).

## Your Privacy Rights
You may request access to, correction of, or deletion of your personal data, and may withdraw consent at any time — for example via the [unsubscribe facility](/newsletter/unsubscribe) or by contacting us through the [contact page](/contact).

## Cookies and Analytics
This website uses a small number of cookies and similar technologies. Optional cookies are only set with your consent. Details are in our [Cookie Policy](/cookie-policy), where you can also change your preferences.

## Children's Privacy
This is a corporate website intended for business audiences. It is not directed at children and we do not knowingly collect personal data from children.

## Policy Updates
We may update this policy as the website develops. Material changes will be reflected on this page with an updated revision date.

## Contact Information
Privacy questions and requests may be directed to [info@ecpgglobal.com](mailto:info@ecpgglobal.com) or through our [contact page](/contact).
TEXT,
                1
            ),

            self::p(
                'cookie-policy',
                'Cookie Policy',
                'privacy',
                'Privacy and Data Protection',
                'This policy explains how ECPG GLOBAL, a strategic initiative of Xerin Logistics Limited within Xerin Group Limited, uses cookies and similar technologies on this website, and how you can control them.',
                <<<'TEXT'
## What Are Cookies?
Cookies are small text files stored on your device by a website. Similar technologies, such as browser local storage, can serve comparable purposes — for example remembering your preferences.

## Why We Use Cookies
We use a small number of cookies and storage technologies to keep this website secure and functioning, to remember your choices and, where you consent, to understand how the website is used so we can improve it.

## Essential Cookies
Strictly necessary cookies keep the site secure and functioning — for example session and security cookies required for forms and authenticated areas, and the record of your cookie preferences. These cannot be switched off.

## Analytics Cookies
Where enabled, optional analytics cookies help us understand aggregated website usage. They are only set after you give consent, and non-essential tracking technologies are not loaded before consent where consent is required.

## Functional Cookies
Optional functional storage remembers choices such as language, region or display preferences, so the website behaves the way you left it.

## Third-Party Cookies
Where third-party services are embedded in future, they may set their own cookies. Any such cookies will be optional, disclosed in this policy and controlled through your cookie preferences.

## Cookie Preferences
Manage your optional cookie preferences below. Your choice is stored in this browser and can be changed at any time. The same controls are available through the cookie banner shown on your first visit.

## Managing Cookies
You can also control or delete cookies through your browser settings at any time. Blocking essential cookies may affect website functionality such as forms.

## Policy Updates
We may update this policy as the website develops. Material changes will be reflected on this page. Questions about cookies can be sent through our [contact page](/contact).
TEXT,
                2
            ),

            self::p(
                'disclaimer',
                'Disclaimer',
                'terms',
                'Website Terms',
                'The information published on this website is provided by ECPG GLOBAL, a strategic initiative of Xerin Logistics Limited within Xerin Group Limited, for general corporate information purposes only.',
                <<<'TEXT'
## General Website Information
This website presents corporate information about the ECPG GLOBAL initiative. It is provided for general information only and does not constitute an offer, solicitation, commitment or professional advice of any kind.

## Development-Stage Information
ECPG GLOBAL is a developing trade infrastructure initiative. Content describing gateway infrastructure, logistics capabilities, digital systems and connectivity refers to proposed, planned or developing concepts unless expressly stated otherwise, and does not represent operational services currently available to the public.

## Proposed Infrastructure
Any descriptions or visualisations of terminals, facilities, processing capabilities or network coverage on this website represent development concepts. They must not be interpreted as existing operational facilities or confirmed services.

## Forward-Looking Statements
Statements about the initiative's vision, planned capabilities or future network are forward-looking and inherently uncertain. Actual outcomes may differ materially. Nothing on this website is a promise or guarantee of future development or performance.

## Third-Party Information
References to potential partner categories are illustrative of the collaboration model only. No institutional partnership, approval or agreement is implied unless expressly announced through official corporate communications.

## External Links
This website may link to external websites operated by third parties, including companies within Xerin Group Limited. We do not control and are not responsible for the content or practices of external websites.

## No Professional Advice
Nothing on this website constitutes legal, financial, investment, logistics or other professional advice. Any prospective partnership, investment or commercial engagement is subject to separate formal negotiation and agreement.

## Information Accuracy
While we take care to keep information accurate and current, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy or availability of the website or its content. Reliance on any information provided is strictly at your own risk.

## Contact Information
Questions about this disclaimer may be directed to [info@ecpgglobal.com](mailto:info@ecpgglobal.com) or through our [contact page](/contact).
TEXT,
                2
            ),

            self::p(
                'data-protection',
                'Data Protection Policy',
                'privacy',
                'Privacy and Data Protection',
                'ECPG GLOBAL, operated by Xerin Logistics Limited within Xerin Group Limited, is committed to protecting personal data handled through this website in line with applicable data protection principles, including the Tanzania Personal Data Protection Act. This policy is subject to corporate legal review.',
                <<<'TEXT'
## Data Protection Principles
We handle personal data lawfully, fairly and transparently; collect it for specified, legitimate purposes; limit it to what is necessary; keep it accurate; retain it no longer than needed; and protect it with appropriate security measures.

## Personal Information Handling
We process personal data submitted through this website: partnership enquiry details (name, company, country, position, email, telephone, area of interest and message) and newsletter subscription details (email address and consent), together with limited technical metadata used for security and spam prevention.

## Data Collection
Data is collected only through the forms you choose to submit and the technical logs required to operate and secure the website. No personal data is collected for purposes incompatible with those described in the [Privacy Policy](/privacy-policy).

## Access Controls
Access to personal data is restricted to authorised personnel within the corporate group who need it to handle enquiries, subscriptions or website administration. Administrative access to the website is authenticated.

## Data Storage
Enquiry and subscription records are stored in secured application storage operated for the website. Administrative actions on published content are recorded in an audit trail.

## Data Retention
Personal data is retained only for as long as necessary for the purposes described in the [Privacy Policy](/privacy-policy), after which it is securely deleted or anonymised.

## Secure Data Disposal
When retention ends, records are deleted or irreversibly anonymised so that they can no longer be associated with an identifiable individual.

## Data Breach Response
Suspected personal data breaches are assessed and handled under an internal response process, including containment, evaluation of risk to individuals and notification where required by applicable law.

## Third-Party Processors
Where service providers support the website — for example hosting or email delivery — they process data only under instructions and safeguards appropriate to the service. No processor is permitted to use the data for its own purposes.

## International Transfers
Where personal data is processed outside your country, we apply safeguards appropriate to the nature of the data and consistent with applicable law.

## Individual Rights
You may request access to, correction of, or deletion of your personal data, and may withdraw consent at any time — for example via the [unsubscribe facility](/newsletter/unsubscribe) or the [contact page](/contact).

## Accountability
Responsibility for data protection within the initiative rests with the leadership of Xerin Logistics Limited under the oversight of Xerin Group Limited. This policy is reviewed as the website and its processing activities evolve.
TEXT,
                3
            ),

            self::p(
                'acceptable-use',
                'Acceptable Use Policy',
                'policies',
                'Corporate Policies',
                'This policy sets out the terms on which you may use the ECPG GLOBAL website, operated by Xerin Logistics Limited within Xerin Group Limited.',
                <<<'TEXT'
## Purpose
This policy protects the integrity, security and lawful operation of the website. It applies to every visitor and supplements the [Terms of Use](/terms-of-use).

## Acceptable Website Use
You may use this website to learn about the ECPG GLOBAL initiative, review corporate publications and make legitimate partnership or subscription enquiries.

## Unauthorised Access
You may not attempt to gain unauthorised access to the website, its servers, administrative areas or connected systems, or interfere with other users' access.

## Malicious Activities
You may not introduce malware, conduct denial-of-service activity, probe, scan or test for vulnerabilities, or otherwise attack the website or its infrastructure.

## Automated Data Collection
You may not use automated means to scrape, crawl or bulk-download website content, or harvest information about other users — including email addresses — without prior written consent.

## Content Abuse
You may not submit false, misleading, fraudulent, defamatory or unlawful material through any form, or use the forms for spam or unsolicited marketing.

## Security Violations
Any attempt to bypass security controls, rate limits or spam protections, or to interfere with the availability or integrity of the website, is prohibited.

## Intellectual Property Misuse
You may not copy, reproduce or misuse the ECPG GLOBAL name, logo, branding or website content contrary to the [Intellectual Property Policy](/intellectual-property), or impersonate ECPG GLOBAL, Xerin Logistics Limited, Xerin Group Limited or their personnel.

## Enforcement
We may restrict or block access to the website where this policy is breached, remove abusive submissions and, where appropriate, report unlawful activity to the relevant authorities.

## Contact Information
Suspected abuse or questions about this policy may be reported through the [contact page](/contact) or to [info@ecpgglobal.com](mailto:info@ecpgglobal.com).
TEXT,
                1
            ),

            self::p(
                'intellectual-property',
                'Intellectual Property Policy',
                'policies',
                'Corporate Policies',
                'All intellectual property rights in this website and its content are owned by or licensed to Xerin Logistics Limited within Xerin Group Limited.',
                <<<'TEXT'
## Ownership of Website Content
The ECPG GLOBAL name, logo, brand identity, website design, text, graphics and all other content on this website are protected by copyright, trademark and other intellectual property laws. All rights are reserved.

## Corporate Name and Branding
"ECPG GLOBAL", the slogan "Simplify Cross-Border Trade." and "Xerin" are identifiers of the corporate group. Registration and trademark protection procedures for the brand are being progressed through corporate legal counsel; nothing on this website grants any right to use them.

## Logo Usage
The official ECPG GLOBAL logo may not be recreated, distorted, recoloured, modified or used in any context without express written permission from Xerin Logistics Limited.

## Images and Photography
Images on this website are either owned by the corporate group or used under licence — including aerial photography used under Creative Commons licences, which are credited on the relevant pages. Licence terms for third-party images remain with their respective authors.

## Text and Publications
All website text, corporate descriptions and publications may not be reproduced, modified, distributed or republished without prior written consent, except as permitted by applicable law.

## Copyright Protection
All website content is protected by copyright. Systematic reproduction, scraping or redistribution of substantial parts of this website is prohibited.

## Restrictions on Reproduction
You may view and print individual pages of this website for personal or internal corporate information purposes only. Any other reproduction requires prior written permission.

## Permission Requests
Requests to use ECPG GLOBAL branding, logo, text or imagery — including media and partner usage — may be directed to [info@ecpgglobal.com](mailto:info@ecpgglobal.com) or through the [contact page](/contact).

## Reporting Infringement
If you believe content on this website infringes your intellectual property rights, please notify us through the [contact page](/contact) with sufficient detail to identify the material concerned, and we will investigate promptly.
TEXT,
                2
            ),

            self::p(
                'accessibility',
                'Accessibility Statement',
                'transparency',
                'Accessibility and Transparency',
                'ECPG GLOBAL is committed to providing a website that is accessible to the widest possible audience, regardless of technology or ability.',
                <<<'TEXT'
## Accessibility Commitment
We aim for this website to follow recognised accessibility practice across structure, navigation, colour contrast and assistive technology support, using the Web Content Accessibility Guidelines (WCAG) as our implementation target. This statement describes our approach; it is not a formal certification.

## Website Accessibility Approach
Accessibility is built into the design system: semantic page structure with landmarks and headings, readable typography, generous spacing and responsive layouts that remain usable at high zoom levels and on small screens.

## Keyboard Navigation
The website is designed to be fully usable with a keyboard alone, including visible focus indicators, skip-friendly structure and escape-key support for menus and dialogs.

## Screen Reader Support
Meaningful images carry alternative text, controls have accessible labels, and page structure is conveyed through semantic HTML landmarks and headings so assistive technologies can interpret each page.

## Colour Contrast
The corporate palette — navy #08234F, orange #FF7900 and white — is applied with attention to text contrast. Interactive elements are designed to remain distinguishable without relying on colour alone.

## Responsive Accessibility
Layouts adapt across smartphones, tablets, laptops and desktops, and support browser zoom and text resizing without loss of content or functionality.

## Known Limitations
As the website develops, some content or documents may not yet meet every guideline. We review accessibility continuously and prioritise remediation in each release. A formal accessibility audit has not yet been completed.

## Accessibility Feedback
If you experience any accessibility barrier on this website, please tell us — your report helps us prioritise fixes. Contact us through the [contact page](/contact).

## Contact Information
Accessibility feedback can be sent to [info@ecpgglobal.com](mailto:info@ecpgglobal.com) or +255 747 007 587.
TEXT,
                1
            ),

            self::p(
                'governance',
                'Corporate Governance & Compliance',
                'policies',
                'Corporate Policies',
                'ECPG GLOBAL is a strategic initiative of Xerin Logistics Limited, operating within the corporate framework of Xerin Group Limited. This page describes the published governance approach of the initiative.',
                <<<'TEXT'
## Corporate Overview
ECPG GLOBAL (E-Commerce, Courier and Postal Gateway) is a developing trade infrastructure initiative. Published information on this website describes corporate structure and governance principles; confidential internal arrangements are not disclosed here.

## Organisational Relationship
Xerin Group Limited provides the corporate foundation and strategic direction for the initiative. Xerin Logistics Limited is the developing company responsible for shaping the gateway concept, building strategic partnerships and driving implementation. See [www.xeringroup.com](https://www.xeringroup.com) and [www.xerinmarket.com](https://www.xerinmarket.com).

## Corporate Accountability
The initiative is developed under the oversight of the corporate group's leadership, with formal governance, compliance and reporting structures applied as the programme progresses from development into implementation.

## Governance Principles
- Integrity and transparency in every engagement.
- Partnership before transactions.
- Infrastructure built for the long term.
- Regional roots, international standards.

## Ethical Business Conduct
The initiative is expected to be conducted lawfully, ethically and in line with the corporate values of the group. Corporate communications distinguish clearly between published information, proposed developments and confirmed facts.

## Responsible Partnerships
Collaboration is sought with organisations committed to advancing international trade connectivity and logistics infrastructure. Partnership discussions are conducted through formal corporate channels and documented agreements.

## Transparency
This website publishes corporate information appropriate for public review. Confidential agreements, internal arrangements, regulatory documents and unapproved institutional partnerships are not published on this website.

## Risk Awareness
As a developing initiative, ECPG GLOBAL evaluates regulatory, operational and commercial considerations as part of its governance process before commitments are made or announced.

## Compliance Approach
Legal, regulatory and compliance matters are coordinated through the corporate group's management and legal counsel. Public policies are maintained in this Legal & Policies Center and are subject to corporate legal review.

## Corporate Enquiries
Governance-related enquiries may be directed to [info@ecpgglobal.com](mailto:info@ecpgglobal.com) or through the [contact page](/contact).
TEXT,
                3
            ),
        ];
    }

    private static function p(string $slug, string $title, string $group, string $category, string $intro, string $content, int $sort): array
    {
        return [
            'slug' => $slug,
            'title' => $title,
            'category' => $category,
            'group' => $group,
            'intro' => $intro,
            'content' => trim($content),
            'meta_title' => $title.' | ECPG GLOBAL',
            'meta_description' => Str::limit($intro, 158),
            'sort_order' => $sort,
        ];
    }
}
