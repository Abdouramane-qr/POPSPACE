# 🎨 POPSPACE - Guide de Branding

> Document de référence pour maintenir une identité visuelle cohérente sur toute la plateforme

---

## 📐 Palette de Couleurs

### Couleur Principale - Bleu POPSPACE
```
#217EFD (RGB: 33, 126, 253)
oklch(0.604 0.184 244.634)
```
**Usage:** Boutons primaires, liens, accents, icônes principales

### Couleur Secondaire - Bleu Foncé
```
#1a66d9 (RGB: 26, 102, 217)
oklch(0.521 0.173 244.634)
```
**Usage:** Dégradés, hover states, ombres colorées

### Dégradé Principal
```css
background: linear-gradient(135deg, #217EFD 0%, #1a66d9 100%);
```
**Usage:** Headers, boutons CTA, sections héros

### Couleurs de Support

#### Succès (Vert)
```
#27ae60 (RGB: 39, 174, 96)
```
**Usage:** Messages de succès, validations, statuts actifs

#### Erreur (Rouge)
```
#e74c3c (RGB: 231, 76, 60)
```
**Usage:** Messages d'erreur, alertes, champs invalides

#### Avertissement (Jaune/Orange)
```
#f39c12 (RGB: 243, 156, 18)
```
**Usage:** Avertissements, états en attente

#### Neutre (Gris)
```
Texte principal: #333333
Texte secondaire: #666666
Texte muted: #B3B3B3
Fond clair: #F1F5F7
Fond blanc: #FFFFFF
```

---

## 🖋️ Typographie

### Famille de Police
```css
font-family: 'Instrument Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
```

### Hiérarchie

#### Titres Principaux (H1)
```css
font-size: 3rem (48px)
font-weight: 700 (Bold)
line-height: 1.2
color: #217EFD ou #333333
```

#### Titres Secondaires (H2)
```css
font-size: 2.2rem (35px)
font-weight: 700 (Bold)
color: #217EFD
```

#### Titres de Section (H3)
```css
font-size: 1.5rem (24px)
font-weight: 600 (Semi-Bold)
color: #333333
```

#### Corps de Texte
```css
font-size: 1rem (16px)
font-weight: 400 (Regular)
line-height: 1.6
color: #333333
```

#### Texte Secondaire
```css
font-size: 0.875rem (14px)
font-weight: 400 (Regular)
color: #666666
```

#### Petits Textes
```css
font-size: 0.75rem (12px)
font-weight: 500 (Medium)
color: #B3B3B3
```

---

## 🎯 Composants UI

### Boutons

#### Bouton Principal (Primary)
```css
background: linear-gradient(135deg, #217EFD, #1a66d9);
color: #FFFFFF;
padding: 18px 35px;
border-radius: 15px;
font-size: 16px;
font-weight: 600;
box-shadow: 0 4px 15px rgba(33, 126, 253, 0.2);

/* Hover */
box-shadow: 0 15px 35px rgba(33, 126, 253, 0.4);
transform: translateY(-3px);
```

#### Bouton Secondaire
```css
background: linear-gradient(135deg, #F1F5F7, #e2e8f0);
color: #333333;
padding: 18px 35px;
border-radius: 15px;
font-size: 16px;
font-weight: 600;

/* Hover */
background: linear-gradient(135deg, #e2e8f0, #d1d9e0);
transform: translateY(-2px);
```

#### Bouton Ghost/Outline
```css
background: transparent;
border: 2px solid #217EFD;
color: #217EFD;
padding: 16px 33px;
border-radius: 15px;

/* Hover */
background: rgba(33, 126, 253, 0.1);
```

### Champs de Formulaire (Input)

```css
padding: 18px 20px;
border: 2px solid #F1F5F7;
border-radius: 15px;
font-size: 16px;
background: #FFFFFF;
transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

/* Focus */
border-color: #217EFD;
box-shadow: 0 0 0 4px rgba(33, 126, 253, 0.1);
transform: translateY(-2px);
```

### Cartes (Cards)

```css
background: #FFFFFF;
border-radius: 20px;
padding: 25px;
box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
border: 2px solid transparent;
transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

/* Hover */
border-color: #217EFD;
box-shadow: 0 10px 40px rgba(33, 126, 253, 0.1);
transform: translateY(-3px);
```

---

## ✨ Effets et Animations

### Ombres

#### Ombre Légère
```css
box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
```

#### Ombre Moyenne
```css
box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
```

#### Ombre Forte
```css
box-shadow: 0 20px 60px rgba(0, 0, 0, 0.16);
```

#### Ombre Colorée (Bleu POPSPACE)
```css
box-shadow: 0 10px 30px rgba(33, 126, 253, 0.3);
```

### Animations

#### Shimmer (Barre de progression)
```css
@keyframes shimmer {
    0%, 100% { background-position: 200% 0; }
    50% { background-position: -200% 0; }
}

animation: shimmer 3s ease-in-out infinite;
background: linear-gradient(90deg, #217EFD, #1a66d9, #217EFD);
background-size: 200% 100%;
```

#### SlideIn (Entrée de contenu)
```css
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

animation: slideIn 0.4s ease-out;
```

#### Float (Arrière-plan)
```css
@keyframes float {
    0%, 100% {
        transform: translate(-50%, -50%) rotate(0deg);
    }
    50% {
        transform: translate(-30%, -30%) rotate(180deg);
    }
}

animation: float 6s ease-in-out infinite;
```

#### Transition Standard
```css
transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
```

---

## 🎨 Bordures et Rayons

### Rayons de Bordure

```css
/* Petit */
border-radius: 12px;

/* Moyen */
border-radius: 15px;

/* Grand */
border-radius: 20px;

/* Extra Grand (Conteneurs) */
border-radius: 25px;

/* Cercle */
border-radius: 50%;
```

---

## 📱 Espacement

### Padding Standard

```css
/* Petit */
padding: 10px 15px;

/* Moyen */
padding: 18px 20px;

/* Grand */
padding: 25px;

/* Extra Grand */
padding: 40px 50px;
```

### Gap/Spacing

```css
/* Entre éléments proches */
gap: 15px;

/* Entre sections */
gap: 25px;

/* Entre blocs majeurs */
gap: 40px;
```

---

## 🏷️ Badges et Tags

### Badge Standard
```css
background: linear-gradient(135deg, rgba(33, 126, 253, 0.1), rgba(26, 102, 217, 0.05));
color: #217EFD;
padding: 6px 16px;
border-radius: 20px;
font-size: 12px;
font-weight: 600;
border: 1px solid rgba(33, 126, 253, 0.2);
```

### Badge Pays
```css
background: linear-gradient(135deg, #F1F5F7, #ffffff);
padding: 8px 16px;
border-radius: 12px;
font-size: 13px;
font-weight: 600;
box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
```

---

## 🌐 Logos et Icônes

### Logo POPSPACE

**Nom:** POPSPACE
**Icône:** ✨ Sparkles (Lucide React)
**Couleur Icône:** Blanc (#FFFFFF) sur fond dégradé bleu

```tsx
<Sparkles className="h-8 w-8 text-white" />
```

### Icônes des Pays

```
🇧🇫 BF - Burkina Faso
🇨🇮 CI - Côte d'Ivoire
🇲🇱 ML - Mali
🇸🇳 SN - Sénégal
🇳🇪 NE - Niger
🇹🇬 TG - Togo
🇧🇯 BJ - Bénin
```

### Icônes Réseaux Sociaux

```
📱 Snapchat - Gradient: #FFFC00 → #f1c40f
💬 WhatsApp - Gradient: #25D366 → #20b358
📸 Instagram - Gradient: #f09433 → #e6683c → #dc2743 → #cc2366 → #bc1888
👥 Facebook - Gradient: #1877F2 → #166fe5
```

---

## 📐 Layout et Structure

### Container Principal
```css
max-width: 900px (formulaires)
max-width: 1200px (dashboard)
margin: 0 auto;
padding: 20px;
```

### Responsive Breakpoints
```css
/* Mobile */
@media (max-width: 768px)

/* Tablet */
@media (min-width: 769px) and (max-width: 1024px)

/* Desktop */
@media (min-width: 1025px)
```

---

## 🎯 Exemples d'Utilisation

### Header avec Branding
```tsx
<div className="relative overflow-hidden bg-gradient-to-br from-[#217EFD] to-[#1a66d9] px-10 py-12 text-center text-white">
    <div className="relative z-10 flex items-center justify-center gap-3">
        <Sparkles className="h-8 w-8" />
        <h1 className="text-5xl font-bold">POPSPACE</h1>
    </div>
    <p className="relative z-10 mt-2 text-lg opacity-90">
        Rejoignez la communauté des influenceurs
    </p>
</div>
```

### Bouton Primary
```tsx
<Button className="h-14 rounded-2xl bg-gradient-to-r from-[#217EFD] to-[#1a66d9] font-semibold hover:shadow-[0_10px_30px_rgba(33,126,253,0.4)]">
    Action
</Button>
```

### Input avec Focus State
```tsx
<Input className="h-14 rounded-2xl border-2 border-gray-200 focus:border-[#217EFD] focus:shadow-[0_0_0_4px_rgba(33,126,253,0.1)]" />
```

### Card Interactive
```tsx
<div className="rounded-2xl border-2 border-gray-200 bg-white p-6 transition-all hover:border-[#217EFD] hover:shadow-[0_10px_30px_rgba(33,126,253,0.2)] hover:translate-y-[-3px]">
    {/* Contenu */}
</div>
```

---

## ✅ Checklist de Cohérence

Avant de valider un composant, vérifier :

- [ ] Utilise les couleurs POPSPACE (#217EFD, #1a66d9)
- [ ] Bordures arrondies (15px à 25px)
- [ ] Transitions fluides (cubic-bezier)
- [ ] Ombres cohérentes
- [ ] Typographie Instrument Sans
- [ ] Espacement standard (gap, padding)
- [ ] États hover/focus définis
- [ ] Responsive design
- [ ] Animations appropriées

---

## 📝 Notes Importantes

1. **Toujours utiliser les dégradés** pour les éléments CTA importants
2. **Animations subtiles** - privilégier la fluidité à l'exubérance
3. **Accessibilité** - contraste minimum 4.5:1 pour le texte
4. **Performance** - utiliser transform au lieu de top/left pour les animations
5. **Cohérence** - réutiliser les composants existants avant d'en créer de nouveaux

---

**Version:** 1.0
**Dernière mise à jour:** 20 Novembre 2025
**Maintenu par:** Équipe POPSPACE
