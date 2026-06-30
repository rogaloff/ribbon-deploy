<meta charset="UTF-8"><meta http-equiv="X-UA-Compatible" content="IE=edge"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
  // Builder configuration consumed by builder-purchase.js. When embedded in the
  // BigCommerce Stencil theme set embedded:true and parentOrigin to the store URL.
  window.RB_CONFIG = {
    apiBase: 'https://app.rogaloff.com/api',
    builderVersion: 'award-decal-2.0',
    physicalProductId: 112,
    digitalProductId: 113,
    embedded: false,
    parentOrigin: '*'
  };
</script>
<link href="https://app.rogaloff.com/assets/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet" /><!-- Style css --><!-- Responsive css -->
<link href="https://app.rogaloff.com/assets/css/responsive.css" rel="stylesheet" />
<link href="https://app.rogaloff.com/assets/css/style.css" rel="stylesheet" /><link rel="preconnect" href="https://fonts.googleapis.com" /><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin /><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet" /><link href="https://app.rogaloff.com/assets/css/builder-rm.css" rel="stylesheet" /><!-- start new rack first modal start -->
<section class="modal-main rm-builder py-4">
<div class="loader" style="display:none;"><img alt="Loading..." src="https://app.rogaloff.com/assets/images/loading-gif.webp" /></div>

<div class="container text-center"><img alt="" src="https://www.rogaloffmilitaria.com/assets/images/AW%20Logo.png" style="width: 200px; height: 182px;" /></div>

<div class="container text-center">&nbsp;</div>

<div class="container text-center">To create your ribbon awards in digital form or to order your customised<br />
ribbon bar decal, please launch the interactive builder by clicking the below button&nbsp;<br />
&nbsp;
<p><strong>The interactive tool will pre-load in the background the first time it is accessed by you<br />
Please allow up to 15 seconds for the first screen to populate after selecting your preferred Branch</strong></p>
</div>

<div class="container text-center">&nbsp;</div>

<div class="container text-center"><button class="btn btn-primary rm-btn rm-btn--primary" onclick="showBranch();" type="button">Build Your Ribbon Bar</button></div>

<div class="container text-center">&nbsp;</div>

<div class="container text-center">&nbsp;</div>

<div class="container text-center"><strong>Proudly helping Service Men and Women display thier awards with pride.</strong></div>

<div class="container text-center">&nbsp;</div>

<div class="container text-center">&nbsp;</div>

<div class="container text-center">&nbsp;</div>
</section>

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="newRackFIrst" tabindex="-1">
<div class="modal-dialog modal-xl">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<h5 class="modal-main-head">Select Branch</h5>

<div class="select-branch-main">
<div class="row" id="branch-container">&nbsp;</div>
<!-- <div class="modal-button"><a class="global-btn next-btn"   href="#">Next</a></div> --></div>
</div>
</div>
</div>
</div>
</div>

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="newRackSecond" tabindex="-1">
<div class="modal-dialog modal-xl">
<div class="modal-content"><button aria-label="Close" class="modal-btn-close" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<div class="ribbon-div">
<h5 class="modal-main-head dwn-brd">Select Ribbons</h5>
<button class="clear_rack" id="clearRack">Clear Rack</button></div>

<div class="select-awards-main">
<div class="select-awars-leftbar">
<div class="awars-top-searchbar">
<div class="searchbar"><input aria-label="Search" class="form-control me-2" id="keywrd" name="keyword" placeholder="Search" type="search" /><button class="btn" onclick="searchBranch();" type="button"></button></div>
<input id="branchID" name="branch_id" type="hidden" value="" />
<div class="select-award"><select aria-label="Default select example" class="form-select" id="award-select"> <!-- Options will be dynamically inserted here --> </select></div>
</div>
<input id="parentCategory" name="parent_category" type="hidden" value="" />
<div class="row container mt-4" id="awards-container">&nbsp;</div>

<div id="no-results" style="display: none;">No results found</div>

<div class="modal-pagination results" id="pagination-div">
<p id="pagination-info">Showing 1-9 of 1088 awards</p>

<nav aria-label="Page navigation example">
<ul class="pagination"><!-- Pagination controls will be dynamically inserted here -->
</ul>
</nav>
</div>
</div>

<div class="select-awars-righttbar">
<h5 class="ribbonName">&nbsp;</h5>

<div class="form-check show-overlay"><input id="selectedBranchID" name="selected_branch_id" type="hidden" /><input class="form-check-input" id="overlay" type="checkbox" /> <label class="form-check-label">Add overlay</label></div>

<p class="err-msg totalawrdcount">No award(s) added to rack</p>

<div class="ribbons-items">
<div class="ribbon-item"><!-- <p class="totalawrds">&nbsp;</p> -->
<div class="screenshot-div"><!-- <a href="https://ribbon-bukt.s3.ap-southeast-2.amazonaws.com/demo.jpg" download="" >test</a> -->
<div class="selectedRibbon-container">&nbsp;</div>

<p class="description_text">&nbsp;</p>
</div>
</div>
</div>

<div class="ribbons-btns"><!-- <a class="global-btn next-btn downloadribbon" href="#" onclick="captureAndDownloadContent()">Download Your Ribbon Bar</a> --><a class="global-btn next-btn downloadribbon" href="#" onclick="imagePreview()">Download Your Ribbon Bar </a> <a class="global-btn " href="#" onclick="makeSticker();"> <img alt="" src="https://app.rogaloff.com/assets/images/printer.png" /> Make It a Sticker</a></div>

<div class="single-ribbon-items-main">&nbsp;</div>
</div>
</div>

<div class="modal-button"><a class="global-btn back-btn" data-bs-target="#newRackFIrst" data-bs-toggle="modal" href="#">Back</a></div>
</div>
</div>
</div>
</div>
</div>

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="newRackThird" tabindex="-1">
<div class="modal-dialog modal-xl">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<h5 class="modal-main-head dwn-brd">Select Ribbons</h5>

<div class="select-awards-main">
<div class="select-awars-leftbar">
<div class="awards-select-device-main">
<div class="award-select-device-itm">
<h5 class="ribbon_name">&nbsp;</h5>
<input class="ribbon_ID" type="hidden" /></div>
<!-- <div class="form-check"><input class="form-check-input" type="checkbox" /> <label class="form-check-label">Add overlay</label></div> -->

<div class="selected-device-award">
<div class="selected-device-award-item">
<h6>Select Devices</h6>
</div>
</div>

<div class="form-group"><label for="instructure">Personalised text under your ribbon bar (Optional)</label><textarea class="form-control" id="instructure" name="instructure"></textarea></div>
</div>
<input id="added_rack_id" name="addedRackId" type="hidden" value="" /> <input id="added_rack_uniqueID" name="addedUniqueID" type="hidden" value="" />
<div class="modal-button"><a class="global-btn grey-btn" href="#" onclick="cancelThirdRack();">Cancel</a> <a class="global-btn add-to-btn" href="#" id="addtorack" onclick="addToRack();">Add To Rack</a></div>
</div>

<div class="select-awars-righttbar">
<h5 class="ribbonName">&nbsp;</h5>

<div id="target-container">&nbsp;</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- decal size selection modal starts here -->

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="selectRibbonBar" tabindex="-1">
<div class="modal-dialog modal-xl">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" data-bs-dismiss="modal" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<h5 class="modal-main-head dwn-brd">Select Ribbon Bar Decal Size</h5>

<div class="select-awards-main">
<div class="select-awars-leftbar">
<div class="selct-ribbon-screen">
<div class="select-ribbon-icon-top">
<div class="ribbons-items">
<div class="ribbon-item"><!-- <p class="totalawrds">&nbsp;</p> -->
<div class="screenshot-div-select-size">
<div class="selectedRibbon-container">&nbsp;</div>

<p class="description_text">&nbsp;</p>
</div>
</div>
</div>
</div>

<div class="select-ribbon-cnt"><!-- <h5>Select your size from the options below</h5> -->
<p>(Note – size shown in image above is a preview only, and not the actual size of the final product)</p>
</div>

<div class="selct-ribbon-button">
<div class="select-ribbon-optional"><select class="form-select" id="size-selector"><option disabled="disabled" hidden="" selected="selected" value="">Select Ribbon Bar Decal Size</option> </select></div>
<div class="rm-price-preview" id="rm-price-physical" aria-live="polite"></div>

<div class="rm-tc-row"><input id="tc-physical" name="terms" type="checkbox" /> <span>I accept the <a href="#" class="rm-terms-link" onclick="RogaloffBuilder.openTermsPhysical(); return false;">Terms &amp; Conditions</a></span></div>

<div class="select-ribbons-btns"><a class="global-btn cancel" href="#" onclick="cancelFinalRack();">Make Changes</a> <a class="global-btn add-to-crt" href="#" onclick="RogaloffBuilder.proceedToCheckout('physical-decal');">Proceed to Checkout</a></div>
</div>
</div>
</div>

<div class="select-awars-righttbar">
<h5 class="ribbonName">&nbsp;</h5>
<!-- <p class="err-msg">No award(s) added to rack</p> -->

<div class="ribbons-items">
<div class="ribbon-item">
<p class="err-msg totalawrdcount">Awards Total</p>
</div>
</div>
<!-- <div class="ribbons-btns"><a class="global-btn next-btn downloadribbon" href="#" onclick="captureAndDownloadContentFromSizePage()">Download Your Ribbon Bar </a></div> -->

<div class="single-ribbon-items-main">
<div class="rebon-item-single">&nbsp;</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- decal size selection modal ends here --><!-- image preview modal starts here -->

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="imagePreviewModal" tabindex="-1">
<div class="modal-dialog modal-xl">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" data-bs-dismiss="modal" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<h5 class="modal-main-head dwn-brd">Your Ribbon Bar Preview</h5>

<div class="select-awards-main">
<div class="select-awars-leftbar">
<div class="selct-ribbon-screen">
<div class="select-ribbon-icon-top">
<div class="ribbons-items">
<div class="ribbon-item">
<div class="screenshot-div-select-size">
<div class="selectedRibbon-container">&nbsp;</div>

<p class="description_text">&nbsp;</p>
</div>
</div>
</div>
</div>

<div class="select-ribbon-cnt">
<p>(Note – size shown in image above is a preview only, and not the actual size of the final product)</p>
</div>

<h1>BEFORE YOU DOWNLOAD YOUR RIBBON BAR</h1>

<p>Please kindly note that once your order has been placed and paid for, it is automatically generated for immediate download and unable to be changed. Manual changes required after payment may incur additional charges.</p>

<div id="makechanges-container"><a class="global-btn next-btn downloadribbon" href="#" onclick="backToMainModal();">Make Changes</a></div>
</div>
</div>

<div class="select-awars-righttbar">
<h5 class="ribbonName">&nbsp;</h5>
<!-- <p class="err-msg">No award(s) added to rack</p> -->

<div class="ribbons-items">
<div class="ribbon-item">
<p class="err-msg totalawrdcount">Awards Total</p>
</div>
</div>

<div class="ribbons-btns"><!-- <a class="global-btn next-btn downloadribbon" href="#" onclick="captureAndDownloadContentFromSizePage()">Download Your Ribbon Bar</a> --><a class="global-btn next-btn downloadribbon" href="#" onclick="previewToCheckout()">Download Your Ribbon Bar </a></div>

<div class="single-ribbon-items-main">
<div class="rebon-item-single">&nbsp;</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- image preview modal ends here --><!-- email and shipping address modal starts here -->

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="emailModal" tabindex="-1">
<div class="modal-dialog modal-md">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<h5 class="modal-main-head dwn-brd">Confirm your order</h5>
<p style="font-size:13px;color:var(--rm-muted);margin:4px 0 14px;">Your download link is sent to your BigCommerce order email. To send it to a different address, enter it below (optional).</p>

<div class="form-group"><input class="form-control" id="customer_email" type="email" placeholder="Alternate delivery email (optional)" /><div class="rm-tc-row"><input id="tc" name="terms" type="checkbox" /> <span>I accept the <a href="#" class="rm-terms-link" onclick="RogaloffBuilder.openTerms(); return false;">Terms &amp; Conditions</a></span></div></div>

<div class="rm-price-preview" id="rm-price-digital" aria-live="polite"></div>
<div class="modal-button email-btns"><a class="global-btn next-btn" onclick="backEmailform();">Back</a> <a class="global-btn next-btn" onclick="RogaloffBuilder.proceedToCheckout('digital-download');">Proceed to Checkout</a></div>
</div>
</div>
</div>
</div>
</div>
<!-- email and shipping address modal ends here --><!-- email and shipping address modal starts here -->

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="shippingModal" tabindex="-1">
<div class="modal-dialog modal-md">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body">
<div class="modal-inner">
<h5 class="modal-main-head dwn-brd">Please fill the details to confirm your order</h5>

<div class="form-group"><input class="form-control" name="customer_name" placeholder="Enter Your Name" type="text" /> <input class="form-control" id="shipping_customer_email" name="email" placeholder="Enter Your Email" type="text" />
<div class="contact-details"><textarea class="form-control" name="address" placeholder="Address" type="text"></textarea><input class="form-control" name="city" placeholder="City" type="text" /> <input class="form-control" name="state" placeholder="State" type="text" /> <!-- <select name="country" placeholder="Country"> --> <select id="countrySelect" name="country" placeholder="Country"> </select> <input class="form-control" name="pincode" placeholder="Postcode" type="text" /></div>

<div class="out-of-city"><!-- <p id="outOfcountry">&nbsp;</p> --><input class="medal_device delivery_rates" id="outOfcountryRate" name="out_of_country_cost" type="radio" />International Delivery</div>

<div class="shipping-details" id="shippingOptionsContainer">&nbsp;</div>
<input id="shipping_tc" name="terms" type="checkbox" /> <a href="https://www.rogaloffmilitaria.com/terms-conditions" target="_blank">Accept Terms and Conditions</a></div>

<div class="modal-button email-btns"><a class="global-btn next-btn" onclick="shippingBack();">Back</a> <a class="global-btn next-btn" onclick="shippingEmailSubmit();">Submit</a></div>
</div>
</div>
</div>
</div>
</div>
<!-- email and shipping address modal ends here -->

<div aria-hidden="true" aria-labelledby="staticBackdropLabel" class="modal fade new-rack-modal" data-bs-backdrop="static" data-bs-keyboard="false" id="checkoutModal" tabindex="-1">
<div class="modal-dialog modal-xl cheoutModal-dialog">
<div class="modal-content"><button aria-label="Close" class="clear-rack-close-btn" data-bs-dismiss="modal" type="button"><img alt="" src="https://app.rogaloff.com/assets/images/modal-close.png" /></button>

<div class="modal-body"><input id="tp" name="total_price" type="hidden" value="" /> <input id="orID" name="order_id" type="hidden" value="" />
<div class="modal-inner">
<h5 class="modal-main-head dwn-brd">Ribbon Bar Decal Confirmation</h5>

<div class="select-awards-main">
<div class="select-awars-leftbar">
<div class="products-checout-main"><input id="orderID" name="order_id" type="hidden" />
<table class="table">
    <thead>
        <tr>
            <th scope="col">Product</th>
            <th class="sizeSelected" scope="col">Selected Size</th>
            <!-- <th scope="col">Pricing</th> -->
            <th class="sticker_property" scope="col">Quantity</th>
            <!-- <th scope="col">Total</th> -->
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
            <div class="product-detail">
            <div class="selectedRibbon-container">&nbsp;</div>

            <p class="description_text">&nbsp;</p>
            </div>
            </td>
            <td class="sizeSelected" id="slSizeval">&nbsp;</td>
            <!-- <td id="eachPrice">&nbsp;</td> --><!-- <td id="priceForSize" class="slSize"></td> -->
            <td class="sticker_property"><input class="form-control number-increase" id="qtId" placeholder="0" type="number" /></td>
            <td><!-- <div class="totalPrice">&nbsp;</div> --></td>
        </tr>
    </tbody>
</table>
</div>
</div>

<div class="select-awars-righttbar">
<div class="checkout-subtotal-box">
<table class="table">
    <thead>
        <tr>
            <th>Subtotal</th>
            <th class="subtotalPrice">&nbsp;</th>
        </tr>
        <tr>
            <td colspan="2"><!-- <p class="shipping_rate" id="shippingCost"></p> -->
            <p class="shipping_rate domestic_cost"><span class="checkout_cost">Shipping Cost </span><span id="domesticCost"></span></p>

            <p class="shipping_rate internation_shipping_rate"><span class="checkout_cost">International Shipping</span><span id="outOFcountryCost"></span></p>
            </td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th>Total</th>
            <th class="totalPrice">&nbsp;</th>
        </tr>
    </tbody>
</table>

<div class="checkout-subtotal-button"><a class="global-btn" href="#" onclick="checkOut();">Checkout</a></div>
</div>
</div>
</div>

<p class="change-checkout-text">&nbsp;</p>

<div class="modal-button checkout-back-btn">&nbsp;</div>
</div>
</div>
</div>
</div>
</div>
<!-- Digital Terms & Conditions modal (self-contained overlay) -->
<div id="rm-terms-modal" class="rm-terms-modal" role="dialog" aria-modal="true" aria-labelledby="rm-terms-title" style="display:none;">
  <div class="rm-terms-backdrop" onclick="RogaloffBuilder.closeTerms()"></div>
  <div class="rm-terms-dialog">
    <button type="button" class="rm-terms-close" aria-label="Close" onclick="RogaloffBuilder.closeTerms()">&times;</button>
    <h5 id="rm-terms-title">Digital Download — Terms &amp; Conditions</h5>
    <div class="rm-terms-body">
      <p>Your custom ribbon-bar artwork is a <strong>digital product</strong>, delivered as a downloadable file. Please read and accept the following before purchasing:</p>
      <ul>
        <li><strong>Non-refundable.</strong> Because digital items are made to your specification and delivered electronically, all sales are final. We do not offer refunds, returns, or exchanges on digital downloads once the order is placed.</li>
        <li><strong>Delivery.</strong> Your download link is sent to your order email (or the alternate email you provide). Please check the artwork carefully before you complete your purchase.</li>
        <li><strong>Personal use.</strong> The artwork is supplied for your personal use. It remains subject to Rogaloff Militaria's copyright and may not be resold or redistributed.</li>
        <li><strong>Accuracy.</strong> You are responsible for confirming the ribbons, badges and order shown in the preview are correct prior to checkout.</li>
      </ul>
      <p class="rm-terms-note">Physical decal orders are covered by our standard returns policy and are not affected by these digital-item terms.</p>
    </div>
    <div class="rm-terms-actions">
      <a href="#" class="global-btn add-to-btn" onclick="RogaloffBuilder.acceptTerms(); return false;">I Accept</a>
      <a href="#" class="global-btn cancel" onclick="RogaloffBuilder.closeTerms(); return false;">Close</a>
    </div>
  </div>
</div>
<!-- Physical Decal Terms & Conditions modal (self-contained overlay) -->
<div id="rm-terms-modal-physical" class="rm-terms-modal" role="dialog" aria-modal="true" aria-labelledby="rm-terms-physical-title" style="display:none;">
  <div class="rm-terms-backdrop" onclick="RogaloffBuilder.closeTermsPhysical()"></div>
  <div class="rm-terms-dialog">
    <button type="button" class="rm-terms-close" aria-label="Close" onclick="RogaloffBuilder.closeTermsPhysical()">&times;</button>
    <h5 id="rm-terms-physical-title">Physical Decal &mdash; Terms &amp; Conditions</h5>
    <div class="rm-terms-body">
      <p>Your ribbon-bar decal is a <strong>printed, made-to-order item</strong>, produced to the specification you submit. Please read and accept the following before purchasing:</p>
      <ul>
        <li><strong>Made to order.</strong> Production begins on the artwork you submit, so the ribbons, badges and order shown in the preview are the item you will receive.</li>
        <li><strong>Check before checkout.</strong> You are responsible for confirming the ribbons, badges and their order are correct prior to completing your purchase.</li>
        <li><strong>Returns.</strong> Physical decal orders are covered by Rogaloff Militaria's standard returns policy. Because each decal is custom-made, returns or exchanges may be limited to faulty or incorrectly produced items.</li>
        <li><strong>Personal use.</strong> The artwork is supplied for your personal use. It remains subject to Rogaloff Militaria's copyright and may not be resold or redistributed.</li>
      </ul>
    </div>
    <div class="rm-terms-actions">
      <a href="#" class="global-btn add-to-btn" onclick="RogaloffBuilder.acceptTermsPhysical(); return false;">I Accept</a>
      <a href="#" class="global-btn cancel" onclick="RogaloffBuilder.closeTermsPhysical(); return false;">Close</a>
    </div>
  </div>
</div>
<!-- <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script> --><!-- <script src="https://secure.ewaypayments.com/scripts/eCrypt.js"></script> --><script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script><script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.min.js"></script><!-- custom js --><script src="https://app.rogaloff.com/assets/js/custom.js"></script><script src="https://app.rogaloff.com/assets/js/builder-purchase.js"></script><script src="https://app.rogaloff.com/assets/js/builder-core.js"></script>