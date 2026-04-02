@extends('layouts.app')

@section('title', $tool->meta_title ?? $tool->name)
@section('meta_description', $tool->meta_description ?? $tool->description)

@section('head')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "{{ $tool->name }}",
  "operatingSystem": "All",
  "applicationCategory": "DeveloperApplication",
  "description": "{{ $tool->description }}",
  "offers": {
    "@type": "Offer",
    "price": "0",
    "priceCurrency": "USD"
  },
  "url": "{{ url()->current() }}"
}
</script>
@endsection

@section('content')
<div class="bg-slate-50 dark:bg-dark-bg py-12 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs -->
        <nav class="flex mb-8 text-sm text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-brand-500">Home</a>
            <span class="mx-2">/</span>
            <span>{{ $tool->category->name }}</span>
            <span class="mx-2">/</span>
            <span class="text-slate-900 dark:text-white font-medium">{{ $tool->name }}</span>
        </nav>

        <div class="bg-white dark:bg-dark-card rounded-2xl shadow-xl border border-slate-200 dark:border-dark-border overflow-hidden">
            <div class="p-8 border-b border-slate-100 dark:border-dark-border flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900 dark:text-white">{{ $tool->name }}</h1>
                    <p class="mt-2 text-slate-500 dark:text-slate-400">{{ $tool->description }}</p>
                </div>
                @auth
                <button
                    id="favorite-toggle"
                    data-tool-id="{{ $tool->id }}"
                    class="p-2 rounded-full border border-slate-200 dark:border-dark-border hover:bg-slate-100 dark:hover:bg-slate-900 text-slate-500"
                    title="Save to favorites"
                >
                    <svg id="favorite-icon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                </button>
                @endauth
            </div>

            <div class="p-8">
                <form id="tool-form" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Input</label>
                        <textarea id="input_data" name="input_data" class="input-area" placeholder="Paste your content here..."></textarea>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <button type="submit" class="btn-primary flex items-center space-x-2">
                            <span>Process</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button type="button" id="clear-btn" class="px-4 py-2 border border-slate-300 dark:border-dark-border text-slate-700 dark:text-slate-300 rounded-lg hover:bg-slate-50 dark:hover:bg-dark-border transition-colors">
                            Clear
                        </button>
                        <button type="button" id="sample-btn" class="px-4 py-2 text-brand-600 dark:text-brand-400 font-medium hover:underline">
                            Load Sample
                        </button>
                    </div>

                    <div id="result-container" class="hidden animate-in fade-in duration-500">
                        <div class="flex justify-between items-end mb-2">
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Output</label>
                            <div class="flex space-x-2">
                                <button type="button" id="download-btn" class="text-xs font-medium text-brand-600 dark:text-brand-400 hover:underline">Download (.txt)</button>
                                <button type="button" id="clear-output-btn" class="text-xs font-medium text-red-600 dark:text-red-400 hover:underline">Clear Output</button>
                            </div>
                        </div>
                        <div class="relative">
                            <textarea id="output_data" readonly class="input-area bg-slate-50 dark:bg-slate-950/50 cursor-default"></textarea>
                            <button type="button" id="copy-btn" class="absolute top-4 right-4 p-2 bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-lg text-slate-500 hover:text-brand-500 shadow-sm transition-all focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Example Section -->
            <div class="p-8 bg-slate-50 dark:bg-slate-900/30 border-t border-slate-100 dark:border-dark-border">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-6">How it works & Examples</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Example Input</h4>
                        <pre class="p-4 bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl text-xs font-mono dark:text-slate-300 overflow-x-auto" id="example-input">Loading...</pre>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-500 uppercase tracking-wider mb-3">Example Output</h4>
                        <pre class="p-4 bg-white dark:bg-dark-card border border-slate-200 dark:border-dark-border rounded-xl text-xs font-mono dark:text-slate-300 overflow-x-auto" id="example-output">Loading...</pre>
                    </div>
                </div>
                <div class="mt-8 prose prose-slate dark:prose-invert max-w-none text-sm text-slate-600 dark:text-slate-400">
                    <p>DevConvertHub's <strong>{{ $tool->name }}</strong> is designed for high-performance data processing. Simply paste your data into the input box above, click "Process", and your results will be ready in milliseconds. You can then copy the output directly or download it as a file for your workspace.</p>
                </div>
            </div>
        </div>

        <!-- Related Tools -->
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Related Tools</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedTools as $rTool)
                <a href="{{ route('tools.show', $rTool->slug) }}" class="tool-card group">
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white group-hover:text-brand-500 transition-colors">{{ $rTool->name }}</h3>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputArea = document.getElementById('input_data');
    const outputArea = document.getElementById('output_data');
    const resultContainer = document.getElementById('result-container');
    const toolForm = document.getElementById('tool-form');
    const sampleBtn = document.getElementById('sample-btn');
    const clearBtn = document.getElementById('clear-btn');
    const clearOutputBtn = document.getElementById('clear-output-btn');
    const downloadBtn = document.getElementById('download-btn');
    const copyBtn = document.getElementById('copy-btn');
    const exampleInput = document.getElementById('example-input');
    const exampleOutput = document.getElementById('example-output');
    const favoriteToggle = document.getElementById('favorite-toggle');

    // Handle Form Submission
    toolForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const input = inputArea.value;
        const btn = e.target.querySelector('button[type="submit"]');
        
        if (!input) {
            alert('Please provide some input data.');
            return;
        }

        btn.disabled = true;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<span>Processing...</span>';

        try {
            const response = await fetch('{{ route('tools.convert', $tool->slug) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ input_data: input })
            });

            if (response.status === 401) {
                window.location.href = '{{ route('login') }}';
                return;
            }

            const data = await response.json();
            
            if (response.ok) {
                outputArea.value = data.output;
                resultContainer.classList.remove('hidden');
                outputArea.focus();
            } else {
                alert(data.error || 'Something went wrong');
            }
        } catch (error) {
            alert('Error: ' + error.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });

    // Copy Content
    copyBtn.addEventListener('click', () => {
        outputArea.select();
        document.execCommand('copy');
        
        const originalSvg = copyBtn.innerHTML;
        copyBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>';
        setTimeout(() => { copyBtn.innerHTML = originalSvg; }, 2000);
    });

    // Clear All
    clearBtn.addEventListener('click', () => {
        inputArea.value = '';
        outputArea.value = '';
        resultContainer.classList.add('hidden');
    });

    // Clear Output Only
    clearOutputBtn.addEventListener('click', () => {
        outputArea.value = '';
        resultContainer.classList.add('hidden');
    });

    // Download Logic
    downloadBtn.addEventListener('click', () => {
        const text = outputArea.value;
        const blob = new Blob([text], { type: 'text/plain' });
        const anchor = document.createElement('a');
        anchor.download = '{{ $tool->slug }}' + '.txt';
        anchor.href = (window.webkitURL || window.URL).createObjectURL(blob);
        anchor.dataset.downloadurl = ['text/plain', anchor.download, anchor.href].join(':');
        anchor.click();
    });

    // Sample & Example Loading
    const slug = '{{ $tool->slug }}';
    let sample = '';
    let exOut = '';

    if (slug.includes('json')) {
        sample = '{\n  "name": "DevConvertHub",\n  "type": "Toolbox",\n  "count": 100\n}';
        exOut = '{\n  "name": "DevConvertHub",\n  "type": "Toolbox",\n  "count": 100\n}'; // Simplified
    } else if (slug.includes('csv')) {
        sample = 'id,tool,status\n1,JSON Formatter,Active\n2,Base64,Active';
        exOut = '[\n  {"id": "1", "tool": "JSON Formatter", "status": "Active"}\n]';
    } else if (slug.includes('base64')) {
        sample = 'Hello Developers!';
        exOut = 'SGVsbG8gRGV2ZWxvcGVycyE=';
    } else {
        sample = 'Example input for ' + slug;
        exOut = 'Processed output for ' + slug;
    }

    sampleBtn.addEventListener('click', () => {
        inputArea.value = sample;
    });

    exampleInput.textContent = sample;
    exampleOutput.textContent = exOut;

    // Favorite toggle
    if (favoriteToggle) {
        favoriteToggle.addEventListener('click', async () => {
            const toolId = favoriteToggle.getAttribute('data-tool-id');
            try {
                const response = await fetch('/favorites/' + toolId, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                if (response.status === 401) {
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                const data = await response.json();
                const icon = document.getElementById('favorite-icon');
                if (data.favorite) {
                    icon.setAttribute('fill', '#eab308');
                } else {
                    icon.setAttribute('fill', 'none');
                }
            } catch (e) {
                console.error(e);
                alert('Could not update favorites.');
            }
        });
    }
});
</script>
@endpush
