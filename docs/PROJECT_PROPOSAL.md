# AI Smart Assistant Web Application: Midterm Proposal

## Introduction
Students and general users often spend time searching for explanations, rewriting content, and summarizing notes. The AI Smart Assistant Web Application provides a single web platform for these tasks. Users can chat with an AI assistant and summarize text. The system uses Laravel for server-side logic, MySQL for persistent data, Bootstrap 5 for the user interface, and the Google AI Studio Gemini API for generated responses.

## Problem Statement
- Users switch between different websites for chat and summarization.
- Long learning materials take time to review.
- Users need a simple way to save and revisit AI conversations.
- A web project is needed to demonstrate secure backend integration with an AI service.

## Objectives
1. Build a responsive web application using Laravel and Bootstrap 5.
2. Provide secure registration, login, and logout.
3. Integrate the Google AI Studio Gemini API on the server side.
4. Support AI chat and text summarization.
5. Store users, chats, messages, and summaries in MySQL.
6. Apply input validation and user-level data ownership.

## Scope
### Included
- User authentication.
- Personal dashboard.
- AI chat and conversation history.
- Text summarizer.
- MySQL persistence.

### Not included in the first midterm version
- File/PDF upload and OCR.
- Voice input or speech output.
- Image generation.
- Subscription and payment.
- Admin analytics and multi-provider switching.

## Functional Requirements
- The system shall allow a visitor to register and sign in.
- The system shall allow an authenticated user to create and view personal chats.
- The system shall send chat prompts to the Gemini API and display the response.
- The system shall save user and assistant messages.
- The system shall summarize submitted text.
- The system shall save generated summaries.

## Non-Functional Requirements
- Responsive layout for desktop and mobile.
- Passwords hashed by Laravel.
- API keys stored in environment variables, not browser code.
- Authenticated routes protected by middleware.
- Users cannot access another user's chat records.
- Validate and limit user input.
- Show a useful error when the AI provider is unavailable.

## Technology Stack
- Laravel / PHP: routing, validation, authentication, controllers, services.
- MySQL: persistent relational data.
- Bootstrap 5: responsive user interface.
- HTML/CSS: page structure and styling.
- Google AI Studio (Gemini API): chat completion and summarization.
- Git: source control.

## Database ERD

```mermaid
erDiagram
    USERS ||--o{ CHATS : owns
    CHATS ||--o{ MESSAGES : contains
    USERS ||--o{ SUMMARIES : creates

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        timestamps created_at
    }
    CHATS {
        bigint id PK
        bigint user_id FK
        string title
        timestamps created_at
    }
    MESSAGES {
        bigint id PK
        bigint chat_id FK
        enum role
        longtext content
        timestamps created_at
    }
    SUMMARIES {
        bigint id PK
        bigint user_id FK
        longtext original_text
        longtext summary_text
        timestamps created_at
    }
```

## UI Pages
1. Register: create an account.
2. Login: authenticate an existing user.
3. Dashboard: show usage totals and recent chats.
4. AI Chat: create conversations and send prompts.
5. Chat History: revisit previous conversations.
6. Summarizer: submit text and view a generated summary.

## Workflow
1. Visitor opens the application.
2. Visitor registers or signs in.
3. Laravel authenticates the user and opens the dashboard.
4. User chooses Chat or Summarizer.
5. Controller validates input.
6. AiService sends a server-side request to the Gemini API.
7. The result is returned to the controller and displayed.
8. User-related records are stored in MySQL.
9. User can revisit saved chat history.

## Testing Plan
- Register with valid and invalid data.
- Reject duplicate email registration.
- Login with correct and incorrect credentials.
- Verify guest users cannot open protected pages.
- Create a chat and send a message.
- Confirm both user and assistant messages are stored.
- Confirm one user cannot open another user's chat URL.
- Test summarizer with valid text.
- Test missing or invalid Gemini API configuration.
- Test the layout at desktop and mobile widths.

## Limitations and Future Improvements
AI responses may be incorrect, and the application depends on network connectivity and provider availability. Future versions may add document upload, quiz generation, voice support, admin management, and multiple AI providers.
