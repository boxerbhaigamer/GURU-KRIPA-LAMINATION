<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$page_title = "Chatbot Settings - Admin";

include __DIR__ . '/includes/admin-header.php';

?>

<div class="container-fluid my-4">
    <div class="row">
        <div class="col-12">
            <h2><i class="fas fa-robot"></i> Chatbot Settings</h2>
            <p class="text-muted">Rule-based customer assistance chatbot - No API keys required!</p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-8">
            <!-- Status Card -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-check-circle"></i> Chatbot Status</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <strong>Chatbot is Active!</strong> Your rule-based chatbot is working and ready to assist customers.
                    </div>

                    <div class="mb-4">
                        <h6>Current Configuration:</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Chatbot Type:</strong></td>
                                <td><span class="badge bg-primary">Rule-Based (Free)</span></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td><span class="badge bg-success">Active</span></td>
                            </tr>
                            <tr>
                                <td><strong>API Required:</strong></td>
                                <td><span class="badge bg-info">No - Works Offline</span></td>
                            </tr>
                            <tr>
                                <td><strong>Response Time:</strong></td>
                                <td><span class="badge bg-success">Instant</span></td>
                            </tr>
                            <tr>
                                <td><strong>Widget Location:</strong></td>
                                <td>Bottom-right corner (all pages)</td>
                            </tr>
                        </table>
                    </div>

                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> How It Works:</h6>
                        <p class="mb-0">This chatbot uses intelligent pattern matching to understand customer questions and provide helpful responses about your products, services, orders, and more. No external APIs or configuration needed!</p>
                    </div>
                </div>
            </div>

            <!-- Capabilities Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-brain"></i> Chatbot Capabilities</h5>
                </div>
                <div class="card-body">
                    <p>The chatbot can help customers with:</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-shopping-bag text-primary"></i> Products & Shopping</h6>
                            <ul class="small">
                                <li>Product information</li>
                                <li>Featured products</li>
                                <li>Product categories</li>
                                <li>Pricing information</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-tools text-warning"></i> Repair Services</h6>
                            <ul class="small">
                                <li>Service descriptions</li>
                                <li>Repair booking guidance</li>
                                <li>Pricing estimates</li>
                                <li>Location information</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-box text-success"></i> Orders & Delivery</h6>
                            <ul class="small">
                                <li>Order tracking help</li>
                                <li>Shipping information</li>
                                <li>Delivery times</li>
                                <li>Return policy</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-phone text-info"></i> Contact & Support</h6>
                            <ul class="small">
                                <li>Store location</li>
                                <li>Contact details</li>
                                <li>Business hours</li>
                                <li>Payment methods</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Test Examples Card -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-comments"></i> Try These Questions</h5>
                </div>
                <div class="card-body">
                    <p>Visit your website and try asking the chatbot:</p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <small>"Show me latest products"</small>
                                </div>
                            </div>
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <small>"How much does screen repair cost?"</small>
                                </div>
                            </div>
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <small>"Track my order"</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <small>"What payment methods do you accept?"</small>
                                </div>
                            </div>
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <small>"Where is your store located?"</small>
                                </div>
                            </div>
                            <div class="card bg-light mb-2">
                                <div class="card-body py-2">
                                    <small>"What's your return policy?"</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Quick Actions Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="<?php echo SITE_URL; ?>" target="_blank" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-external-link-alt"></i> Test Chatbot on Website
                    </a>
                    <a href="<?php echo SITE_URL; ?>/ajax/chatbot.php" target="_blank" class="btn btn-outline-secondary w-100 mb-2">
                        <i class="fas fa-code"></i> View Chatbot Code
                    </a>
                </div>
            </div>

            <!-- Features Card -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-star"></i> Features</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Instant Responses</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> No API Keys Needed</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Works Offline</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Product Information</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Order Assistance</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Repair Service Info</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> 24/7 Availability</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Mobile Responsive</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Quick Reply Buttons</li>
                        <li class="mb-2"><i class="fas fa-check text-success"></i> Beautiful UI</li>
                    </ul>
                </div>
            </div>

            <!-- Customization Card -->
            <div class="card mb-4 border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-palette"></i> Customization</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-2"><strong>Want to customize?</strong></p>
                    <ul class="small mb-0">
                        <li><strong>Responses:</strong> Edit <code>ajax/chatbot.php</code></li>
                        <li><strong>Colors:</strong> Edit <code>assets/css/chatbot.css</code></li>
                        <li><strong>Quick Replies:</strong> Edit <code>assets/js/chatbot.js</code></li>
                    </ul>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card mb-4 border-info">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Did You Know?</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-0">
                        This rule-based chatbot is perfect for small to medium businesses. It provides instant, helpful responses without any monthly costs or API limitations!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
