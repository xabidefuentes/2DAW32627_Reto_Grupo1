<%@ tag description="Estructura común: head, cabecera del Rastro y contenido" pageEncoding="UTF-8" %>
<%@ attribute name="titulo" required="true" %>
<%@ taglib prefix="c" uri="jakarta.tags.core" %>
<%@ taglib prefix="fmt" uri="jakarta.tags.fmt" %>
<%-- scope="request" para que las páginas también formateen los precios en español --%>
<fmt:setLocale value="es_ES" scope="request"/>
<c:set var="ctx" value="${pageContext.request.contextPath}"/>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><c:out value="${titulo}"/> · El Rastro · Txoko</title>
    <link rel="stylesheet" href="${ctx}/css/txoko.css">
    <link rel="stylesheet" href="${ctx}/css/rastro.css">
    <link rel="stylesheet" href="${ctx}/css/xabi.css">
    <link rel="stylesheet" href="${ctx}/css/ibai.css">
    <link rel="stylesheet" href="${ctx}/css/david.css">
    <link rel="stylesheet" href="${ctx}/css/iker.css">
    <script src="${ctx}/js/txoko.js"></script>
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header class="rastro-cab">
    <a class="volver" href="${initParam.txokoUrl}"><svg class="icono" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg> Volver a Txoko</a>
    <a class="logo" href="${ctx}/catalogo.jsp"><span class="logo-marca">t</span><span class="logo-texto">rastro</span></a>
    <span class="sp"></span>
    <a class="btn btn-secundario btn-pequeno" href="${ctx}/vender.jsp">Vender un libro</a>
    <a class="btn-icono carrito" href="${ctx}/carrito.jsp" aria-label="Carrito, ${carrito.size()} libros">
        <svg class="icono" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h3l2 12h10l2-8H7"/><circle cx="10" cy="20" r="1.2"/><circle cx="17" cy="20" r="1.2"/></svg>
        <c:if test="${not empty carrito}"><span class="insignia">${carrito.size()}</span></c:if>
    </a>
    <a class="avatar avatar-s" href="${ctx}/mis-libros.jsp" aria-label="Mi espacio en El Rastro">AN</a>
</header>
<main class="rastro-pag" id="contenido">
    <jsp:doBody/>
</main>
</body>
</html>
