<?php
/*
Plugin Name: MdRepairs Enhanced AI Chatbot
Description: Advanced chat widget with page content awareness and data recovery expertise
Version: 2.0
Author: Md Repairs
*/

if (!defined('ABSPATH')) exit;

// ---- Shortcode: [openai_chatbot] ----
add_shortcode('openai_chatbot', function () {
    $nonce = wp_create_nonce('aocb_nonce');

    ob_start(); ?>
    <style>
      /* Floating Chat Button - Enhanced Design */
      #aocb-toggle {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: linear-gradient(135deg, #171825 0%, #132e53 100%);
        color: #fff;
        border-radius: 50%;
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        font-size: 24px;
        z-index: 9999;
        transition: all 0.3s ease;
        border: 3px solid rgba(255,255,255,0.2);
      }

      #aocb-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
      }

      #aocb-toggle.notification {
        animation: pulse 2s infinite;
      }

      @keyframes pulse {
        0% { box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4); }
        50% { box-shadow: 0 8px 25px rgba(102, 126, 234, 0.8), 0 0 0 10px rgba(102, 126, 234, 0.1); }
        100% { box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4); }
      }

      /* Chat Box - Modern Glass Design */
      #aocb {
        position: fixed;
        bottom: 100px;
        right: 20px;
        width: 400px;
        max-height: 600px;
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 20px;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(20px);
        display: none;
        flex-direction: column;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        z-index: 9999;
        overflow: hidden;
        animation: slideUp 0.3s ease-out;
      }

      @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
      }

      #aocb-header {
        padding: 16px 20px;
        background: linear-gradient(135deg, #171825 0%, #132e53 100%);
        color: #fff;
        font-weight: 600;
        text-align: center;
        position: relative;
      }

      #aocb-close {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        opacity: 0.8;
        transition: opacity 0.2s;
      }

      #aocb-close:hover {
        opacity: 1;
      }

      #aocb-messages {
        flex: 1;
        padding: 16px 20px;
        overflow-y: auto;
        background: transparent;
        font-size: 14px;
        line-height: 1.5;
      }

      #aocb-form {
        display: flex;
        gap: 10px;
        padding: 16px 20px;
        border-top: 1px solid rgba(0,0,0,0.1);
        background: rgba(248,250,252,0.8);
      }

      #aocb-input {
        flex: 1;
        padding: 12px 16px;
        border: 1px solid rgba(203,213,225,0.6);
        border-radius: 25px;
        font-size: 14px;
        background: rgba(255,255,255,0.9);
        transition: all 0.2s ease;
      }

      #aocb-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      }

      #aocb-send {
        padding: 12px 20px;
        border: none;
        border-radius: 25px;
        background: linear-gradient(135deg, #171825 0%, #132e53 100%);
        color: #fff;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s ease;
      }

      #aocb-send:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      }

      #aocb-send:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
      }

      /* Chat Bubbles - Enhanced Design */
      .aocb-bubble {
        padding: 12px 16px;
        border-radius: 18px;
        max-width: 85%;
        margin: 8px 0;
        white-space: pre-wrap;
        word-wrap: break-word;
        position: relative;
        animation: bubbleIn 0.3s ease-out;
      }

      @keyframes bubbleIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
      }

      .aocb-user { 
        background: linear-gradient(135deg, #171825 0%, #132e53 100%);
        color: #fff;
        margin-left: auto;
        border-bottom-right-radius: 5px;
      }

      .aocb-bot { 
        background: #e6f0f9;
        color: #334155;
        margin-right: auto;
        border: 1px solid rgba(203,213,225,0.5);
        border-bottom-left-radius: 5px;
      }

      /* Typing Animation - Enhanced */
      .typing {
        display: flex;
        gap: 6px;
        padding: 12px 16px;
        align-items: center;
      }

      .typing span {
        width: 8px;
        height: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        animation: blink 1.4s infinite;
      }

      .typing span:nth-child(2) { animation-delay: 0.2s; }
      .typing span:nth-child(3) { animation-delay: 0.4s; }

      @keyframes blink {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
        40% { opacity: 1; transform: scale(1); }
      }

      /* Error Message */
      #aocb-error {
        color: #dc2626;
        font-size: 12px;
        display: none;
        padding: 8px 20px;
        background: rgba(254,226,226,0.8);
        border-top: 1px solid rgba(248,113,113,0.3);
      }

      /* Status Indicators */
      .aocb-status {
        font-size: 11px;
        opacity: 0.7;
        text-align: center;
        padding: 5px;
        color: #64748b;
      }

      /* Suggested Questions */
      .aocb-suggestions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin: 10px 0;
      }

      .aocb-suggestion {
        background: rgba(102, 126, 234, 0.1);
        border: 1px solid rgba(102, 126, 234, 0.2);
        border-radius: 12px;
        padding: 8px 12px;
        cursor: pointer;
        font-size: 13px;
        color: #4338ca;
        transition: all 0.2s ease;
      }

      .aocb-suggestion:hover {
        background: rgba(102, 126, 234, 0.15);
        transform: translateY(-1px);
      }

      /* Mobile Responsive */
      @media (max-width: 480px) {
        #aocb {
          width: calc(100vw - 40px);
          max-height: 70vh;
          bottom: 90px;
          right: 20px;
          left: 20px;
        }
      }
    </style>

    <!-- Floating Button -->
    <div id="aocb-toggle"><span><img src="https://mdrepairs.com/wp-content/uploads/2025/09/mes24.png" alt="message"></span></div>

    <!-- Chat Box -->
    <div id="aocb">
      <div id="aocb-header">
        MDrepairs AI Assistant
        <button id="aocb-close">×</button>
      </div>
      <div id="aocb-messages">
        <div class="aocb-status">👋 Hi! I'm your data recovery specialist. Ask me about our services, pricing, or any technical questions!</div>
        <div class="aocb-suggestions">
          <div class="aocb-suggestion" data-question="What are your data recovery prices?">💰 What are your data recovery prices?</div>
          <div class="aocb-suggestion" data-question="How does the mail-in process work?">📦 How does the mail-in process work?</div>
          <div class="aocb-suggestion" data-question="Can you recover my phone data?">📱 Can you recover my phone data?</div>
          <div class="aocb-suggestion" data-question="What's your success rate?">📊 What's your success rate?</div>
        </div>
      </div>
      <form id="aocb-form">
        <input id="aocb-input" type="text" placeholder="Ask about data recovery services..." required />
        <button id="aocb-send" type="submit">Send</button>
      </form>
      <div id="aocb-error"></div>
    </div>

    <script>
    (function(){
      const toggle = document.getElementById('aocb-toggle');
      const chatbox = document.getElementById('aocb');
      const closeBtn = document.getElementById('aocb-close');
      const form = document.getElementById('aocb-form');
      const input = document.getElementById('aocb-input');
      const sendBtn = document.getElementById('aocb-send');
      const box = document.getElementById('aocb-messages');
      const err = document.getElementById('aocb-error');
      const suggestions = document.querySelectorAll('.aocb-suggestion');
      const endpoint = "<?php echo admin_url('admin-ajax.php'); ?>";
      const nonce = "<?php echo esc_js($nonce); ?>";

      let isOpen = false;
      let isLoading = false;

      // Toggle chat
      toggle.addEventListener('click', ()=> {
        isOpen = !isOpen;
        chatbox.style.display = isOpen ? 'flex' : 'none';
        if (isOpen) {
          input.focus();
          toggle.classList.remove('notification');
        }
      });

      // Close chat
      closeBtn.addEventListener('click', ()=> {
        isOpen = false;
        chatbox.style.display = 'none';
      });

      // Handle suggestion clicks
      suggestions.forEach(suggestion => {
        suggestion.addEventListener('click', () => {
          const question = suggestion.getAttribute('data-question');
          input.value = question;
          sendMessage();
        });
      });

   function pushBubble(text, who){
    const wrap = document.createElement('div');
    const bubble = document.createElement('div');
    bubble.className = 'aocb-bubble ' + (who === 'user' ? 'aocb-user' : 'aocb-bot');

    if (who === 'bot') {
        // Escape HTML
        const escapeHTML = str => str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        let formattedText = escapeHTML(text)
            .replace(/###\s*/g, '')                      // remove ### headings
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>') // bold
            .replace(/\*(.*?)\*/g, '<em>$1</em>')             // italic
            .replace(/\n/g, '<br>');                          // line breaks

        bubble.innerHTML = formattedText;
    } else {
        bubble.textContent = text;
    }

    wrap.appendChild(bubble);
    box.appendChild(wrap);
    box.scrollTop = box.scrollHeight;

    const suggestions = document.querySelector('.aocb-suggestions');
    if (suggestions) suggestions.style.display = 'none';
}



      function showTyping(){
        const wrap = document.createElement('div');
        const bubble = document.createElement('div');
        bubble.className = 'aocb-bubble aocb-bot';
        bubble.id = 'aocb-typing';
        bubble.innerHTML = '<div class="typing"><span></span><span></span><span></span></div>';
        wrap.appendChild(bubble);
        box.appendChild(wrap);
        box.scrollTop = box.scrollHeight;
      }

      function hideTyping(){
        const typing = document.getElementById('aocb-typing');
        if (typing) typing.parentElement.remove();
      }

      function sendMessage() {
        const msg = input.value.trim();
        if(!msg || isLoading) return;
        
        err.style.display = 'none';
        pushBubble(msg, 'user');
        input.value = '';
        isLoading = true;
        sendBtn.disabled = true;
        sendBtn.textContent = 'Sending...';
        
        showTyping();

        // Get page content for context
        const pageContent = document.body.innerText;
        const pageTitle = document.title;
        const currentUrl = window.location.href;

        const body = new FormData();
        body.append('action', 'aocb_chat');
        body.append('message', msg);
        body.append('page_content', pageContent.substring(0, 5000)); // Limit content size
        body.append('page_title', pageTitle);
        body.append('current_url', currentUrl);
        body.append('_ajax_nonce', nonce);

        fetch(endpoint, { method: 'POST', body })
          .then(res => res.json())
          .then(data => {
            hideTyping();
            const reply = data.success ? data.reply : (data.message || 'Something went wrong. Please try again.');
            pushBubble(reply, 'bot');
          })
          .catch(ex => {
            hideTyping();
            pushBubble('Connection error. Please check your internet and try again.', 'bot');
            err.textContent = 'Request failed: ' + ex.message;
            err.style.display = 'block';
          })
          .finally(() => {
            isLoading = false;
            sendBtn.disabled = false;
            sendBtn.textContent = 'Send';
            input.focus();
          });
      }

      form.addEventListener('submit', function(e){
        e.preventDefault();
        sendMessage();
      });

      // Enter key support
      input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
          e.preventDefault();
          sendMessage();
        }
      });

      // Add notification effect periodically
      setInterval(() => {
        if (!isOpen) {
          toggle.classList.add('notification');
          setTimeout(() => toggle.classList.remove('notification'), 3000);
        }
      }, 30000);

    })();
    </script>
    <?php
    return ob_get_clean();
});

// ---- Enhanced AJAX handler ----
add_action('wp_ajax_aocb_chat', 'aocb_enhanced_chat_handler');
add_action('wp_ajax_nopriv_aocb_chat', 'aocb_enhanced_chat_handler');

function aocb_enhanced_chat_handler(){
    check_ajax_referer('aocb_nonce');

    $user_input = isset($_POST['message']) ? wp_strip_all_tags(wp_unslash($_POST['message'])) : '';
    $page_content = isset($_POST['page_content']) ? wp_strip_all_tags(wp_unslash($_POST['page_content'])) : '';
    $page_title = isset($_POST['page_title']) ? wp_strip_all_tags(wp_unslash($_POST['page_title'])) : '';
    $current_url = isset($_POST['current_url']) ? esc_url_raw($_POST['current_url']) : '';
    
    if (empty($user_input)) {
        wp_send_json(array('success' => false, 'message' => 'Empty message.'));
    }

    $apiKey = "api_key_here"; 
    if (!$apiKey) {
        wp_send_json(array('success' => false, 'message' => 'API key missing.'));
    }

    // Extract FAQs and pricing from page content
    $faqs_info = extract_faqs_from_content($page_content);
    $pricing_info = extract_pricing_from_content($page_content);
    $services_info = extract_services_from_content($page_content);

    // Enhanced system prompt with page context and data recovery expertise
    $system_prompt = "You are an expert data recovery consultant for MdRepairs, a professional data recovery company operating from New Jersey with nationwide mail-in services. You have access to the current page content and should provide accurate, helpful responses about data recovery services.

CURRENT PAGE CONTEXT:
Page Title: {$page_title}
Page URL: {$current_url}
Page Content Summary: {$page_content}

FAQs Found: {$faqs_info}
Pricing Information: {$pricing_info}
Services Information: {$services_info}

CORE EXPERTISE AREAS:
- **Hard Drive Recovery**: Clicking drives, PCB repair, head swaps, firmware issues, clean room operations
- **SSD/NVMe Recovery**: Firmware repair, chip-off recovery, controller failures, NAND reconstruction
- **Mobile Device Recovery**: iPhone/Android data recovery, water damage, logic board repair, micro-soldering
- **Flash Drive/SD Card Recovery**: Controller bypass, NAND chip reading, monolithic flash recovery
- **RAID/Server Recovery**: Multi-disk failures, rebuild services, business data recovery
- **Specialized Equipment**: PC-3000 systems, DeepSpar tools, Ace Labs hardware, clean-room facilities

RESPONSE QUALITY STANDARDS:
1. ALWAYS provide accurate, detailed, and helpful responses
2. Reference specific page content when relevant to user's question
3. Use **bold formatting** for important terms and service names
4. Explain technical concepts in simple, understandable language
5. Focus on mail-in service process and nationwide availability
6. Emphasize professional expertise and high success rates
7. Address security, privacy, and data protection concerns
8. Provide clear next steps (free evaluation, contact information)
9. Be reassuring about data recovery possibilities
10. Never give vague or incomplete answers - always be comprehensive

FORMATTING RULES:
- Use **bold** for service names, important features, and key benefits
- Use bullet points for lists of services or process steps
- Include specific technical details when explaining recovery processes
- Always end with a clear call-to-action or next step

COMMUNICATION STYLE:
- Professional yet approachable tone
- Confident in technical expertise
- Empathetic to customer data loss situations
- Clear about capabilities and limitations
- Focus on solutions and positive outcomes

If page content contains specific FAQs, pricing, or service details, reference them directly. If information isn't available on the current page, provide comprehensive data recovery guidance based on your extensive expertise while encouraging contact for specific cases.";

    $payload = array(
        "model" => "gpt-4o-mini",
        "messages" => array(
            array("role" => "system", "content" => $system_prompt),
            array("role" => "user", "content" => $user_input),
        ),
        "temperature" => 0.4,
        "max_tokens" => 800
    );

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ));
    curl_setopt($ch, CURLOPT_POSTFIELDS, wp_json_encode($payload));

    $raw = curl_exec($ch);
    $errno = curl_errno($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($errno) {
        wp_send_json(array('success' => false, 'message' => 'cURL error: ' . $error));
    }

    $json = json_decode($raw, true);
    if ($status >= 400 || !isset($json['choices'][0]['message']['content'])) {
        $msg = isset($json['error']['message']) ? $json['error']['message'] : ('HTTP ' . $status);
        wp_send_json(array('success' => false, 'message' => 'API error: ' . $msg));
    }

    $reply = trim($json['choices'][0]['message']['content']);
    wp_send_json(array('success' => true, 'reply' => $reply));
}

// Helper function to extract FAQs from page content
function extract_faqs_from_content($content) {
    $faqs = array();
    
    // Look for FAQ patterns
    if (preg_match_all('/(?:Q:|Question:|FAQ:|Frequently Asked Questions?)[:\s]*(.+?)(?:A:|Answer:)[:\s]*(.+?)(?=(?:Q:|Question:|FAQ:|\n\n|$))/s', $content, $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $faqs[] = array(
                'question' => trim($match[1]),
                'answer' => trim($match[2])
            );
        }
    }
    
    return !empty($faqs) ? json_encode($faqs) : 'No specific FAQs found on this page.';
}

// Helper function to extract pricing from page content
function extract_pricing_from_content($content) {
    $pricing = array();
    
    // Look for pricing patterns
    if (preg_match_all('/\$(\d+(?:\.\d{2})?|\d+(?:,\d{3})*(?:\.\d{2})?)/m', $content, $matches)) {
        $pricing = array_unique($matches[0]);
    }
    
    // Look for pricing context
    $pricing_context = '';
    if (preg_match_all('/(?:price|cost|pricing|fee|charge|rate)[s]?[:\s]*[^\n.!?]*[\$\d][^\n.!?]*/i', $content, $context_matches)) {
        $pricing_context = implode('; ', array_slice($context_matches[0], 0, 3));
    }
    
    return !empty($pricing) ? 'Prices found: ' . implode(', ', $pricing) . ($pricing_context ? ' Context: ' . $pricing_context : '') : 'No specific pricing found on this page.';
}

// Helper function to extract services from page content
function extract_services_from_content($content) {
    $services = array();
    
    // Look for service-related keywords
    $service_keywords = array(
        'hard drive', 'SSD', 'flash drive', 'memory card', 'phone recovery', 
        'tablet recovery', 'RAID', 'server', 'data recovery', 'clean room',
        'PCB repair', 'head swap', 'firmware', 'chip-off'
    );
    
    foreach ($service_keywords as $keyword) {
        if (stripos($content, $keyword) !== false) {
            $services[] = $keyword;
        }
    }
    
    return !empty($services) ? 'Services mentioned: ' . implode(', ', $services) : 'General data recovery services mentioned.';
}

// Admin menu for plugin settings
add_action('admin_menu', 'aocb_admin_menu');

function aocb_admin_menu() {
    add_options_page(
        'MdRepairs Chatbot Settings',
        'MdRepairs Chatbot',
        'manage_options',
        'aocb-settings',
        'aocb_settings_page'
    );
}

function aocb_settings_page() {
    if (isset($_POST['save_settings'])) {
        update_option('aocb_api_key', sanitize_text_field($_POST['api_key']));
        update_option('aocb_company_name', sanitize_text_field($_POST['company_name']));
        echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
    }
    
    $api_key = get_option('aocb_api_key', '');
    $company_name = get_option('aocb_company_name', 'MdRepairs');
    ?>
    <div class="wrap">
        <h1>MdRepairs Chatbot Settings</h1>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row">OpenAI API Key</th>
                    <td><input type="text" name="api_key" value="<?php echo esc_attr($api_key); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th scope="row">Company Name</th>
                    <td><input type="text" name="company_name" value="<?php echo esc_attr($company_name); ?>" class="regular-text" /></td>
                </tr>
            </table>
            <?php submit_button('Save Settings', 'primary', 'save_settings'); ?>
        </form>
        
        <h2>Usage Instructions</h2>
        <p>Use the shortcode <code>[openai_chatbot]</code> on any page where you want the chatbot to appear.</p>
        
        <h3>Features:</h3>
        <ul>
            <li>✅ Reads current page content automatically</li>
            <li>✅ Extracts FAQs and pricing information</li>
            <li>✅ Data recovery expertise built-in</li>
            <li>✅ Modern, responsive design</li>
            <li>✅ Mobile-friendly interface</li>
            <li>✅ Suggested questions for better UX</li>
        </ul>
    </div>
    <?php
}