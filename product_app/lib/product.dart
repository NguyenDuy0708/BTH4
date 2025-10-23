class Product {
  final int id;
  final String name;
  final String? description;
  final double price; // Sửa từ String thành double

  Product({
    required this.id,
    required this.name,
    this.description,
    required this.price,
  });

  factory Product.fromJson(Map<String, dynamic> json) {
    return Product(
      id: json['id'],
      name: json['name'],
      description: json['description'],
      price: (json['price'] as num).toDouble(),
    );
  }
}
