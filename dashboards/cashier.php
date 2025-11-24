<h1>Invoice Details</h1>
<form id="invoice-form" class="form-grid">
    <div class="form-group">
        <label for="branch-code">Branch Code</label>
        <select id="branch-code" required></select>
    </div>
    
    <div class="form-group">
        <label for="supervisor-code">Supervisor Code</label>
        <select id="supervisor-code"></select> 
    </div>
    <div class="form-group">
        <label for="team-leader-code">Team Leader Code</label>
        <select id="team-leader-code"></select> 
    </div>
    <div class="form-group">
        <label for="sales-agent-code">Sales Agent Code</label>
        <select id="sales-agent-code"></select> 
    </div>

    <div class="form-group">
        <label for="invoice-date">Invoice Date</label>
        <input type="date" id="invoice-date" required>
    </div>
    <div class="form-group">
        <label for="policy-number">Policy Number</label>
        <input type="text" id="policy-number" required>
    </div>
    <div class="form-group">
        <label for="premium-amount">Premium Amount</label>
        <input type="number" step="0.01" id="premium-amount" required>
    </div>
    <div class="form-group">
        <label for="payment-frequent">Payment Frequent</label>
        <select id="payment-frequent" required>
            <option value="Monthly">Monthly</option>
            <option value="Quarter">Quarter</option>
            <option value="By Annual">By Annual</option>
            <option value="Annual">Annual</option>
        </select>
    </div>
    <div class="form-group">
        <label for="agent-signature">Agent Signature</label>
        <select id="agent-signature" required>
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>
    </div>
    <div class="form-group">
        <label for="cash-handed-over-date">Cash Handed Over Date</label>
        <input type="date" id="cash-handed-over-date" required>
    </div>
    <div class="form-group sm:col-span-2">
        <button type="submit" class="btn">Save</button>
        <div id="form-message"></div>
    </div>
</form>