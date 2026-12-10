-- Obsidian Desk & Tech Studio schema (Arnold Kenn Fernandez)
-- Creates the hardware catalog table and seeds 8 studio items

CREATE TABLE IF NOT EXISTS studio_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_code VARCHAR(20) NOT NULL UNIQUE,
    title VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    price_php DECIMAL(10, 2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    finish_note VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO studio_items (item_code, title, category, price_php, stock_qty, finish_note) VALUES
('OB-KB01', 'Monolith 75 Aluminum Keyboard', 'Keyboards', 4250.00, 12, 'Anodized matte black CNC frame'),
('OB-KB02', 'Slate Silent Tactile Switch Pack (70x)', 'Keyboards', 1350.00, 28, 'Factory lubed graphite housing'),
('OB-LT03', 'Noir Asymmetric Monitor Light Bar', 'Lighting', 1890.00, 15, 'Zero-glare warm and cool tungsten LED'),
('OB-LT04', 'Graphite Articulated Desk Task Lamp', 'Lighting', 2150.00, 9, 'Weighted charcoal steel base'),
('OB-HB05', 'CarbonDock 7-in-1 Aluminum USB-C Hub', 'Hubs', 1680.00, 20, '100W PD pass-through and 4K HDMI'),
('OB-HB06', 'SlateLink Dual-Slot NVMe Enclosure', 'Hubs', 2490.00, 11, 'Ribbed dark gray aluminum heatsink'),
('OB-DS07', 'Obsidian Felt & Vegan Leather Desk Mat', 'Desk Surfaces', 980.00, 34, '900x400mm anti-slip charcoal weave'),
('OB-DS08', 'Stealth Dual-Tier Monitor Shelf Riser', 'Desk Surfaces', 2790.00, 7, 'Powder-coated black steel legs');
