@php
    // The surrounding section owns the heading, so the form itself only
    // carries an accessible label. No duplicated copy, no second h2.
    $intents = [
        'speak' => 'Invite me to speak',
        'programme' => 'Reserve a seat',
        'consult' => 'Start a conversation',
        'build' => 'Build something',
        'partner' => 'Explore a partnership',
    ];

    $label = $intents[$intent] ?? $intents['speak'];
    $fieldPrefix = 'enquiry-'.$this->getId();

    $messageLabel = match ($intent) {
        'programme' => 'Which programme, and how many seats?',
        'consult' => 'What process do you want to fix?',
        'build' => 'What do you want to build, and who is it for?',
        'partner' => 'What is the partnership idea, and what would each side bring?',
        default => 'Tell me about your event',
    };

    $messageHint = match ($intent) {
        'speak' => 'Who will be in the room, what they already know, and what should change afterwards.',
        'programme' => 'Programme name, preferred dates and seats. I confirm availability before anything is charged.',
        'consult' => 'The process in plain words, who does it now, and what better would look like.',
        'build' => 'The problem, who uses it, and any timeline or existing system. A rough budget range helps.',
        'partner' => 'The audience, what you bring, and the outcome you have in mind.',
        default => '',
    };
@endphp

<div>
    @if ($sent)
        <div class="alert alert--ok" role="status">
            <b>Thanks, your message is in.</b>
            <p>I read these myself. Expect a reply from me within two working days.</p>
        </div>

        <p class="small" style="margin-top:18px">
                In a hurry? Email <a class="link" href="mailto:{{ config('site.contact.email') }}">{{ config('site.contact.email') }}</a>.
        </p>
    @else
        <form wire:submit="submit" aria-label="{{ $label }}" novalidate>
          <noscript><p class="form-note">To send an enquiry without JavaScript, <a class="link" href="mailto:{{ config('site.contact.email') }}">email me directly</a>.</p></noscript>
          <p class="form-note v3-required-note">Fields marked * are required.</p>
          <div class="form-rows">
            @if ($showIntentPicker)
                <label class="field">
                    <span>What would you like to do?</span>
                    <select class="select" wire:model.live="intent">
                        @foreach ($intents as $value => $option)
                            <option value="{{ $value }}">{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <div class="grid grid--2">
                <label class="field">
                    <span>Your name <span aria-hidden="true">*</span></span>
                    <input class="input" type="text" wire:model="name" autocomplete="name"
                           required @error('name') aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-name-error" @enderror>
                    @error('name') <span class="field-error" id="{{ $fieldPrefix }}-name-error" role="alert">{{ $message }}</span> @enderror
                </label>

                <label class="field">
                    <span>Email <span aria-hidden="true">*</span></span>
                    <input class="input" type="email" wire:model="email" autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false"
                           required @error('email') aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-email-error" @enderror>
                    @error('email') <span class="field-error" id="{{ $fieldPrefix }}-email-error" role="alert">{{ $message }}</span> @enderror
                </label>
            </div>

            <div class="grid grid--2">
                <label class="field">
                    <span>Organisation <span style="color:var(--muted);font-weight:400">(optional)</span></span>
                    <input class="input" type="text" wire:model="organisation" autocomplete="organization" @error('organisation') aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-organisation-error" @enderror>
                    @error('organisation') <span class="field-error" id="{{ $fieldPrefix }}-organisation-error" role="alert">{{ $message }}</span> @enderror
                </label>

                <label class="field">
                    <span>{{ $intent === 'speak' ? 'Event date' : 'Preferred date' }}
                        <span style="color:var(--muted);font-weight:400">(optional)</span></span>
                    <input class="input" type="text" wire:model="preferred_date" placeholder="A month, or a specific date" @error('preferred_date') aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-preferred_date-error" @enderror>
                    @error('preferred_date') <span class="field-error" id="{{ $fieldPrefix }}-preferred_date-error" role="alert">{{ $message }}</span> @enderror
                </label>
            </div>

            <label class="field">
                <span>{{ $messageLabel }} <span aria-hidden="true">*</span></span>
                <textarea class="textarea" wire:model="message" rows="5"
                          @if ($messageHint !== '') placeholder="{{ $messageHint }}" @endif
                          required @error('message') aria-invalid="true" aria-describedby="{{ $fieldPrefix }}-message-error" @enderror></textarea>
                @error('message') <span class="field-error" id="{{ $fieldPrefix }}-message-error" role="alert">{{ $message }}</span> @enderror
            </label>
          </div>

            <div class="enquiry-actions">
                <button class="btn btn--primary" type="submit" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">Send enquiry <span aria-hidden="true">↗</span></span>
                    <span wire:loading wire:target="submit">Sending...</span>
                </button>
                <span class="small" style="font-size:13.5px">I usually reply within two working days.</span>
            </div>

            <p class="form-note">
                I only use this to reply to you. No mailing list, no sharing.
            </p>
        </form>
    @endif
</div>
