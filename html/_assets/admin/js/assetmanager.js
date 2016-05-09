function Asset() {
	this.assetTypeId;
	this.categoryId;
	this.config;
	this.created;
	this.createdBy;
	this.fileSrc;
	this.height;
	this.id;
	this.manageable;
	this.updated;
	this.updatedBy;
	this.width;
}

Asset.prototype.setAssetTypeId = function(assetTypeId) { this.assetTypeId = assetTypeId; }
Asset.prototype.setCategoryId = function(categoryId) { this.categoryId = categoryId; }
Asset.prototype.setConfig = function(config) { this.config = config; }
Asset.prototype.setCreated = function(created) { this.created = created; }
Asset.prototype.setCreatedBy = function(createdBy) { this.createdBy = createdBy; }
Asset.prototype.setFileSrc = function(fileSrc) { this.fileSrc = fileSrc; }
Asset.prototype.setHeight = function(height) { this.height = height; }
Asset.prototype.setId = function(id) { this.id = id; }
Asset.prototype.setManageable = function(manageable) { this.manageable = manageable; }
Asset.prototype.setUpdated = function(updated) { this.updated = updated; }
Asset.prototype.setUpdatedBy = function(updatedBy) { this.updatedBy = updatedBy; }
Asset.prototype.setWidth = function(width) { this.width = width; }

Asset.prototype.getAssetTypeId = function() { return this.assetTypeId; }
Asset.prototype.getCategoryId = function() { return this.categoryId; }
Asset.prototype.getConfig = function() { return this.config; }
Asset.prototype.getCreated = function() { return this.created; }
Asset.prototype.getCreatedBy = function() { return this.createdBy; }
Asset.prototype.getFileSrc = function() { return this.fileSrc; }
Asset.prototype.getHeight = function() { return this.height; }
Asset.prototype.getId = function() { return this.id; }
Asset.prototype.getManageable = function() { return this.manageable; }
Asset.prototype.getUpdated = function() { return this.updated; }
Asset.prototype.getUpdatedBy = function() { return this.updatedBy; }
Asset.prototype.getWidth = function() { return this.width; }

