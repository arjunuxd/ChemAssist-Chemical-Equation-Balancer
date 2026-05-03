-- ============================================================
--  ChemAssist: Chemical Equation Balancer
--  Database Setup File
--  Run this in phpMyAdmin or MySQL CLI before launching
-- ============================================================

CREATE DATABASE IF NOT EXISTS chemistry;
USE chemistry;

DROP TABLE IF EXISTS equations;

CREATE TABLE equations (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    input_equation   VARCHAR(255) NOT NULL,
    balanced_equation VARCHAR(255) NOT NULL,
    reaction_type    VARCHAR(100) NOT NULL,
    description      TEXT,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_input (input_equation)
);

-- ============================================================
--  SAMPLE DATA — 50 Common Chemical Equations
-- ============================================================

INSERT INTO equations (input_equation, balanced_equation, reaction_type, description) VALUES

-- SYNTHESIS (Combination) Reactions
('H2+O2',           '2H₂ + O₂ → 2H₂O',                          'Synthesis',        'Formation of water from hydrogen and oxygen'),
('N2+H2',           'N₂ + 3H₂ → 2NH₃',                          'Synthesis',        'Haber process: ammonia synthesis'),
('S+O2',            'S + O₂ → SO₂',                              'Synthesis',        'Combustion of sulfur'),
('C+O2',            'C + O₂ → CO₂',                              'Synthesis',        'Combustion of carbon (complete)'),
('Na+Cl2',          '2Na + Cl₂ → 2NaCl',                         'Synthesis',        'Formation of sodium chloride (table salt)'),
('Mg+O2',           '2Mg + O₂ → 2MgO',                          'Synthesis',        'Magnesium oxide formation'),
('Ca+O2',           '2Ca + O₂ → 2CaO',                          'Synthesis',        'Quicklime production'),
('Al+O2',           '4Al + 3O₂ → 2Al₂O₃',                       'Synthesis',        'Aluminium oxide formation'),
('Fe+O2',           '4Fe + 3O₂ → 2Fe₂O₃',                       'Synthesis',        'Rusting of iron'),
('SO2+H2O',         'SO₂ + H₂O → H₂SO₃',                        'Synthesis',        'Formation of sulfurous acid'),
('SO3+H2O',         'SO₃ + H₂O → H₂SO₄',                        'Synthesis',        'Formation of sulfuric acid'),
('CO2+H2O',         'CO₂ + H₂O → H₂CO₃',                        'Synthesis',        'Formation of carbonic acid'),
('NO2+H2O',         '3NO₂ + H₂O → 2HNO₃ + NO',                  'Synthesis',        'Industrial nitric acid production'),
('P+O2',            '4P + 5O₂ → P₄O₁₀',                         'Synthesis',        'Phosphorus pentoxide formation'),
('H2+Cl2',          'H₂ + Cl₂ → 2HCl',                          'Synthesis',        'Hydrogen chloride synthesis'),

-- DECOMPOSITION Reactions
('H2O',             '2H₂O → 2H₂ + O₂',                          'Decomposition',    'Electrolysis of water'),
('H2O2',            '2H₂O₂ → 2H₂O + O₂',                        'Decomposition',    'Decomposition of hydrogen peroxide'),
('KClO3',           '2KClO₃ → 2KCl + 3O₂',                      'Decomposition',    'Oxygen generation using potassium chlorate'),
('CaCO3',           'CaCO₃ → CaO + CO₂',                        'Decomposition',    'Thermal decomposition of limestone'),
('NaHCO3',          '2NaHCO₃ → Na₂CO₃ + H₂O + CO₂',            'Decomposition',    'Baking soda heating'),
('NH4Cl',           'NH₄Cl → NH₃ + HCl',                        'Decomposition',    'Thermal decomposition of ammonium chloride'),
('Ag2O',            '2Ag₂O → 4Ag + O₂',                         'Decomposition',    'Silver oxide decomposition by heat'),
('HgO',             '2HgO → 2Hg + O₂',                          'Decomposition',    'Decomposition of mercury(II) oxide'),
('MgCO3',           'MgCO₃ → MgO + CO₂',                        'Decomposition',    'Thermal decomposition of magnesium carbonate'),
('NH3',             '4NH₃ + 3O₂ → 2N₂ + 6H₂O',                 'Decomposition',    'Catalytic decomposition of ammonia'),

-- SINGLE DISPLACEMENT Reactions
('Zn+HCl',          'Zn + 2HCl → ZnCl₂ + H₂',                  'Single Displacement', 'Zinc displacing hydrogen from hydrochloric acid'),
('Fe+CuSO4',        'Fe + CuSO₄ → FeSO₄ + Cu',                  'Single Displacement', 'Iron displacing copper from copper sulfate'),
('Mg+H2SO4',        'Mg + H₂SO₄ → MgSO₄ + H₂',                 'Single Displacement', 'Magnesium and sulfuric acid reaction'),
('Al+HCl',          '2Al + 6HCl → 2AlCl₃ + 3H₂',               'Single Displacement', 'Aluminium with hydrochloric acid'),
('Na+H2O',          '2Na + 2H₂O → 2NaOH + H₂',                 'Single Displacement', 'Sodium reacting vigorously with water'),
('Ca+H2O',          'Ca + 2H₂O → Ca(OH)₂ + H₂',                'Single Displacement', 'Calcium reacting with water'),
('Cl2+NaBr',        'Cl₂ + 2NaBr → 2NaCl + Br₂',               'Single Displacement', 'Chlorine displacing bromine'),
('Zn+CuSO4',        'Zn + CuSO₄ → ZnSO₄ + Cu',                 'Single Displacement', 'Zinc displacing copper from solution'),
('Fe+H2SO4',        'Fe + H₂SO₄ → FeSO₄ + H₂',                 'Single Displacement', 'Iron with dilute sulfuric acid'),

-- DOUBLE DISPLACEMENT (Metathesis) Reactions
('NaOH+HCl',        'NaOH + HCl → NaCl + H₂O',                 'Double Displacement', 'Neutralization of sodium hydroxide with HCl'),
('AgNO3+NaCl',      'AgNO₃ + NaCl → AgCl + NaNO₃',             'Double Displacement', 'Precipitation of silver chloride'),
('BaCl2+Na2SO4',    'BaCl₂ + Na₂SO₄ → BaSO₄ + 2NaCl',         'Double Displacement', 'Barium sulfate precipitation'),
('KOH+H2SO4',       '2KOH + H₂SO₄ → K₂SO₄ + 2H₂O',           'Double Displacement', 'Neutralization of KOH with sulfuric acid'),
('Ca(OH)2+HCl',     'Ca(OH)₂ + 2HCl → CaCl₂ + 2H₂O',         'Double Displacement', 'Calcium hydroxide and hydrochloric acid'),
('Na2CO3+HCl',      'Na₂CO₃ + 2HCl → 2NaCl + H₂O + CO₂',     'Double Displacement', 'Sodium carbonate with hydrochloric acid'),
('Pb(NO3)2+KI',     'Pb(NO₃)₂ + 2KI → PbI₂ + 2KNO₃',         'Double Displacement', 'Lead iodide precipitation — "golden rain"'),
('CaCl2+Na2CO3',    'CaCl₂ + Na₂CO₃ → CaCO₃ + 2NaCl',        'Double Displacement', 'Calcium carbonate precipitation'),
('MgSO4+Ba(OH)2',   'MgSO₄ + Ba(OH)₂ → BaSO₄ + Mg(OH)₂',    'Double Displacement', 'Double precipitation reaction'),

-- COMBUSTION Reactions
('CH4+O2',          'CH₄ + 2O₂ → CO₂ + 2H₂O',                 'Combustion',        'Methane combustion (natural gas burning)'),
('C2H6+O2',         '2C₂H₆ + 7O₂ → 4CO₂ + 6H₂O',             'Combustion',        'Ethane combustion'),
('C3H8+O2',         'C₃H₈ + 5O₂ → 3CO₂ + 4H₂O',              'Combustion',        'Propane combustion (LPG)'),
('C6H6+O2',         '2C₆H₆ + 15O₂ → 12CO₂ + 6H₂O',           'Combustion',        'Benzene combustion'),
('C2H5OH+O2',       'C₂H₅OH + 3O₂ → 2CO₂ + 3H₂O',            'Combustion',        'Ethanol combustion'),
('C8H18+O2',        '2C₈H₁₈ + 25O₂ → 16CO₂ + 18H₂O',         'Combustion',        'Octane combustion (gasoline)'),
('C4H10+O2',        '2C₄H₁₀ + 13O₂ → 8CO₂ + 10H₂O',          'Combustion',        'Butane combustion (lighter gas)'),
('C2H2+O2',         '2C₂H₂ + 5O₂ → 4CO₂ + 2H₂O',             'Combustion',        'Acetylene (ethyne) combustion — used in welding'),

-- ACID-BASE (Neutralization) Reactions
('H2SO4+NaOH',      'H₂SO₄ + 2NaOH → Na₂SO₄ + 2H₂O',         'Neutralization',    'Sulfuric acid with sodium hydroxide'),
('H3PO4+KOH',       'H₃PO₄ + 3KOH → K₃PO₄ + 3H₂O',           'Neutralization',    'Phosphoric acid with potassium hydroxide'),
('HNO3+Ca(OH)2',    '2HNO₃ + Ca(OH)₂ → Ca(NO₃)₂ + 2H₂O',    'Neutralization',    'Nitric acid with calcium hydroxide'),
('CH3COOH+NaOH',    'CH₃COOH + NaOH → CH₃COONa + H₂O',       'Neutralization',    'Acetic acid neutralization with NaOH'),

-- REDOX / SPECIAL
('KMnO4+HCl',       '2KMnO₄ + 16HCl → 2KCl + 2MnCl₂ + 5Cl₂ + 8H₂O', 'Redox', 'Potassium permanganate with HCl'),
('Fe2O3+CO',        'Fe₂O₃ + 3CO → 2Fe + 3CO₂',               'Redox',             'Blast furnace — iron extraction from ore'),
('Cu+AgNO3',        'Cu + 2AgNO₃ → Cu(NO₃)₂ + 2Ag',           'Single Displacement', 'Copper displacing silver from silver nitrate'),
('CuO+H2',          'CuO + H₂ → Cu + H₂O',                    'Redox',             'Reduction of copper oxide by hydrogen'),
('MnO2+HCl',        'MnO₂ + 4HCl → MnCl₂ + 2H₂O + Cl₂',     'Redox',             'Chlorine gas laboratory preparation');

-- ============================================================
--  Verification Query (optional — check row count)
-- ============================================================
-- SELECT COUNT(*) AS total_equations FROM equations;