<?php
return [
    'intro' => 'Google Cloud introduced its Professional Agentic Architect certification on 11 November 2026. This guide translates its hybrid assessment into a practical learning and architecture-review checklist for Jaipur engineering students and software professionals.',
    'body_html' => <<<'HTML'
<h2>What the new credential actually assesses</h2>
<p>The Professional Agentic Architect certification is issued by Google Cloud. Google announced a supervised multiple-choice examination together with hands-on Google Skills labs. The aim is to demonstrate decisions made when creating secure, production-oriented multi-step AI agents. It is not a certification issued by Disha Computer Classes, and taking a local course does not automatically confer the credential.</p>
<h2>Turn the exam domains into architecture questions</h2>
<ul>
<li><strong>Rapid prototyping:</strong> When does a low-code workflow prove the idea, and when is a custom application needed?</li>
<li><strong>Agent-assisted coding:</strong> How are generated changes checked through tests, code review and dependency scanning?</li>
<li><strong>Custom Gemini agents:</strong> How are tools, state, external knowledge and error handling connected?</li>
<li><strong>Evaluation and deployment:</strong> What happens when a tool times out, an agent chooses the wrong step or cost exceeds a budget?</li>
<li><strong>Security:</strong> Which identity may access each tool? Which operations require human approval?</li>
</ul>
<h2>A six-stage engineering project for preparation</h2>
<ol>
<li><strong>Define a bounded task:</strong> A fictional college helpdesk agent can search a local policy library and draft answers, but cannot create or alter student records.</li>
<li><strong>Build the baseline:</strong> Implement a single-agent prototype with an explicit tool interface, JSON validation and a deterministic fallback.</li>
<li><strong>Add a workflow:</strong> Plan → retrieve → verify → draft → request approval. Keep an audit trail for each step.</li>
<li><strong>Test bad conditions:</strong> Try irrelevant data, contradictory passages, unavailable APIs, attempted prompt injection and missing permissions.</li>
<li><strong>Make operations visible:</strong> Log tool duration, failure rate, model outputs reviewed, token cost and approval outcomes without exposing private data.</li>
<li><strong>Document decisions:</strong> Draw a sequence diagram and explain why each tool permission, retry rule and human checkpoint exists.</li>
</ol>
<h2>What should the portfolio contain?</h2>
<p>Include a small architecture diagram, a repository with a setup guide, realistic synthetic fixtures, tests for tool failures, evaluation criteria and a concise demo. The code matters, but reviewers should also be able to inspect the assumptions and explain a safe rollback.</p>
<h2>Official preparation resources</h2>
<p>Google Cloud says its hybrid programme includes a proctored knowledge exam and hands-on lab requirements. Its Gemini Agent Ready programme currently lists 35 monthly learning credits for Google Skills. These are learning credits, not a promise of a free certification exam; verify exam pricing and eligibility directly with Google.</p>
<p>Read <a href="https://blog.google/innovation-and-ai/infrastructure-and-cloud/google-cloud/professional-agentic-architect/" target="_blank" rel="noopener">Google's original 11 November announcement</a>, <a href="https://cloud.google.com/blog/topics/training-certifications/google-cloud-agentic-architect-certification-dont-just-prompt-ai-design-it" target="_blank" rel="noopener">the detailed certification overview</a> and <a href="https://developers.google.com/program/gear" target="_blank" rel="noopener">Gemini Agent Ready</a>.</p>
<h2>Who should start here?</h2>
<p>Cloud developers, software engineers and technical architects are the target audience. New learners should first understand a programming language, REST APIs, authentication, testing, cloud fundamentals and data privacy before moving to autonomous workflows.</p>
<p>Disha Computer Classes provides this independent educational explanation; it is not presented as an official Google certification provider.</p>
HTML,
    'faq' => [
      ['question'=>'Is Google Cloud Professional Agentic Architect a two-part certification?', 'answer'=>'Yes. Google describes a proctored multiple-choice examination and practical Google Skills labs.'],
      ['question'=>'Does Disha Computer Classes issue the Google credential?', 'answer'=>'No. The Google Cloud credential is administered by Google Cloud; this page is an independent preparation guide.'],
      ['question'=>'Should beginners start with AI agents immediately?', 'answer'=>'Learn programming, APIs, cloud basics, security and testing first, then build small agentic workflows.'],
    ],
];
