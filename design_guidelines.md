# NextStep Design Guidelines

## Core Visual Identity

**Color Palette:**
- Primary Blue: #64B5F6 (buttons, links, important icons)
- Background: #E3F2FD (main dashboard background)
- Accent Orange: #FFB74D (highlights, secondary actions)
- Dark Blue: Sidebar background
- Status Colors: Green (Accepted), Red (Rejected), Yellow (Pending)

**Typography:**
- Headlines: Poppins (sans-serif) - all titles and headings
- Body Text: PT Sans (sans-serif) - paragraphs, labels, general text
- Load both fonts from Google Fonts CDN

**Icons:**
- Use lucide-react exclusively for all icons
- GraduationCap for logo/branding

**Layout System:**
- Card-based design with rounded corners and soft shadows
- Consistent padding and spacing using Tailwind utilities
- Responsive grid layouts for data presentation

## Authentication Pages (Login & Signup)

**Layout:**
- Full-screen centered design (vertical and horizontal)
- Clean, spacious presentation with breathing room

**Login Page (/):**
- GraduationCap icon at top
- "Welcome to NextStep" heading (Poppins)
- Descriptive subtitle text
- Card container with shadow containing:
  - "Login" title
  - Email field (placeholder: student@nextstep.com)
  - Password field (placeholder: password)
  - "Forgot your password?" link (right-aligned)
  - Primary "Sign In" button (blue #64B5F6)
  - Bottom text: "Don't have an account? Sign up"

**Signup Page (/signup):**
- Same visual structure as login
- "Create an Account" heading
- Card containing:
  - Full Name field
  - Email field
  - Password field
  - Confirm Password field
  - "Create Account" button
  - Bottom text: "Already have an account? Sign in"

## Dashboard Layout Structure

**Sidebar Navigation:**
- Dark blue background
- Collapsible on desktop (expands to show icons + labels, collapses to icons only)
- Hidden on mobile (slides out from left when menu clicked)
- Header with "NextStep" branding
- Navigation links with icons: Dashboard, My Profile, Applications, Universities, Colleges, Essay Helper, My Documents
- Active page highlighted visually
- "Log Out" button anchored at bottom

**Main Content Area:**
- Sticky header with menu icon (mobile) and user avatar (right)
- Avatar dropdown: Profile, Log out links
- Light blue (#E3F2FD) background
- Generous padding around content

## Dashboard Pages

**Dashboard Home:**
- Welcome message with user name
- 4-card grid: Applications Submitted, Pending Review, Offers Received, Decisions Received (each with icon and number)
- Pie chart visualization of application statuses

**My Profile:**
- Comprehensive form with sections:
  - Personal Information: Full Name, Email, Phone, ID Number, profile picture upload
  - Academic Information: Three tables for Grade 11, Grade 12 First Term, Grade 12 Second Term (subjects/grades + report upload)
  - Preferences: Preferred Location, three Preferred Programs fields
- "Save Changes" button

**Applications:**
- Table with columns: University, Program, Status (colored badges), Date Submitted, Feedback
- Clean tabular layout with proper spacing

**Universities:**
- Search bar at top
- Grid of university cards
- Each card: University image, name, location, programs list with requirements, "Estimate My Chance" button per program
- Modal for chance estimator: percentage display, AI reasoning text, "Suggest Alternatives" button

**Colleges:**
- Same structure as Universities page
- Search bar + grid cards
- College image, name, location, popular programs list

**Essay Helper:**
- Two-panel layout
- Left: Large textarea for essay input, "Review My Essay" button
- Right: Initially empty, shows feedback after review (score out of 100, summary, specific suggestions)

**My Documents:**
- "Upload Document" button
- Table: Document Name, Type, Date Uploaded, Actions (view/download/delete buttons)
- Upload modal: name field, type dropdown, file selector

## Images

**University/College Cards:**
- Each card requires a representative image of the institution
- Images should be landscape orientation, consistent aspect ratio across all cards
- Display at top of card with institution name overlaying or positioned below

**No hero images specified** - authentication and dashboard pages use card-based, centered layouts without large hero imagery

## UI Components

**Cards:**
- Rounded corners (Tailwind rounded-lg or rounded-xl)
- Soft drop shadows for depth
- White or light backgrounds
- Proper padding (p-6 or p-8)

**Buttons:**
- Primary: Blue (#64B5F6) with proper hover states
- Secondary: Orange (#FFB74D) for accents
- Proper padding and rounded corners
- Clear, readable text

**Forms:**
- Clear labels above inputs
- Consistent input styling
- Proper spacing between fields
- Validation feedback where appropriate

**Tables:**
- Clean borders or dividers
- Alternating row backgrounds optional for readability
- Proper column alignment
- Status badges with appropriate colors

**Modals:**
- Centered overlay with backdrop
- Card-style container
- Clear close mechanism
- Proper padding and spacing