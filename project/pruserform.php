      <!-- Modal Body -->
                                <div class="modal-body">
                                    <form id="userInformationForm">
                                        <div class="form-group">
                                            <label for="username">Username:</label>
                                            <input type="text" class="form-control" id="username" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="address">Address:</label>
                                            <input type="text" class="form-control" id="address" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="phone">Phone Number:</label>
                                            <input type="text" class="form-control" id="phone" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="additionalComments">Additional Comments or Preferences:</label>
                                            <textarea id="additionalComments" name="additionalComments" rows="4" cols="50"></textarea>
                                        </div>
                                        <button class="btn btn-success mt-3" onclick="payNow()">Proceed to Payment</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                `;